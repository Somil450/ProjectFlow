<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\User;
use App\Models\PasswordReset;

class AuthController extends Controller
{
    private User $userModel;
    private PasswordReset $resetModel;

    public function __construct()
    {
        $this->userModel  = new User();
        $this->resetModel = new PasswordReset();
    }

    // ── GET /login ────────────────────────────────────────────
    public function loginForm(array $params): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/dashboard');
        }
        $error  = $_GET['error'] ?? null;
        $this->view('auth.login', ['error' => $error], 'auth');
    }

    // ── POST /login ───────────────────────────────────────────
    public function login(array $params): void
    {
        $this->validateCsrf();

        $email    = strtolower(trim($this->input('email', '')));
        $password = $this->input('password', '');
        $remember = (bool)$this->input('remember');

        // Rate limiting: max 5 attempts per 15 minutes per email+IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $db = \Core\Database::getInstance();
        $attempts = $db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM login_attempts
             WHERE email = ? AND ip_address = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)",
            [$email, $ip]
        );
        if ((int)($attempts['cnt'] ?? 0) >= 5) {
            $this->view('auth.login', [
                'error' => 'Too many login attempts. Please try again in 15 minutes.',
                'email' => $email,
            ], 'auth');
            return;
        }

        // Validate inputs
        if (empty($email) || empty($password)) {
            $this->view('auth.login', [
                'error' => 'Email and password are required.',
                'email' => $email,
            ], 'auth');
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            // Log failed attempt
            $db->execute(
                "INSERT INTO login_attempts (email, ip_address) VALUES (?,?)",
                [$email, $ip]
            );
            $this->view('auth.login', [
                'error' => 'Invalid email or password.',
                'email' => $email,
            ], 'auth');
            return;
        }

        if (!$user['is_active']) {
            $this->view('auth.login', [
                'error' => 'Your account has been deactivated. Please contact support.',
                'email' => $email,
            ], 'auth');
            return;
        }

        // Successful login - prevent session fixation
        session_regenerate_id(true);
        $_SESSION['user'] = $this->userModel->safeData($user);

        // Remember me
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->updateRememberToken($user['id'], $token);
            setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        }

        $this->userModel->logLogin($user['id']);

        // Redirect to intended URL or dashboard
        $intended = $_SESSION['intended'] ?? '/dashboard';
        unset($_SESSION['intended']);
        $this->redirect($intended);
    }

    // ── GET /register ─────────────────────────────────────────
    public function registerForm(array $params): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/dashboard');
        }
        // Check if registration is enabled
        $db = \Core\Database::getInstance();
        $setting = $db->fetchOne("SELECT value FROM settings WHERE `key` = 'registration_enabled' LIMIT 1");
        if ($setting && $setting['value'] === '0') {
            $this->view('auth.login', ['error' => 'Registration is currently disabled.'], 'auth');
            return;
        }
        $this->view('auth.register', [], 'auth');
    }

    // ── POST /register ────────────────────────────────────────
    public function register(array $params): void
    {
        $this->validateCsrf();

        $name     = trim($this->input('name', ''));
        $email    = strtolower(trim($this->input('email', '')));
        $password = $this->input('password', '');
        $confirm  = $this->input('password_confirmation', '');

        $errors = [];

        if (strlen($name) < 2 || strlen($name) > 100) {
            $errors[] = 'Name must be between 2 and 100 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'An account with this email already exists.';
        }

        if (!empty($errors)) {
            $_SESSION['old_input'] = ['name' => $name, 'email' => $email];
            $this->view('auth.register', ['errors' => $errors], 'auth');
            return;
        }

        $userId = $this->userModel->create([
            'name'              => $name,
            'email'             => $email,
            'password'          => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'role'              => 'member',
            'email_verified_at' => date('Y-m-d H:i:s'), // auto-verify in dev mode
            'is_active'         => 1,
        ]);

        // Auto-login after registration
        session_regenerate_id(true);
        $user = $this->userModel->find($userId);
        $_SESSION['user'] = $this->userModel->safeData($user);

        flash('success', 'Welcome to ProjectFlow! Your account has been created.');
        $this->redirect('/dashboard');
    }

    // ── GET /logout ───────────────────────────────────────────
    public function logout(array $params): void
    {
        // Clear remember token
        if (!empty($_COOKIE['remember_token'])) {
            $user = $this->auth();
            if ($user) {
                $this->userModel->updateRememberToken($user['id'], null);
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();

        $this->redirect('/login');
    }

    // ── GET /forgot-password ──────────────────────────────────
    public function forgotForm(array $params): void
    {
        $this->view('auth.forgot_password', [], 'auth');
    }

    // ── POST /forgot-password ─────────────────────────────────
    public function forgot(array $params): void
    {
        $this->validateCsrf();

        $email = strtolower(trim($this->input('email', '')));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth.forgot_password', ['error' => 'Please provide a valid email.'], 'auth');
            return;
        }

        $user = $this->userModel->findByEmail($email);
        // Always show success message to prevent user enumeration
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $this->resetModel->create($email, $token);

            // Log to file in dev mode (no SMTP needed)
            $resetUrl = url("reset-password/{$token}");
            $logMsg   = "[" . date('Y-m-d H:i:s') . "] Password reset for {$email}: {$resetUrl}\n";
            @file_put_contents(BASE_PATH . '/storage/logs/mail.log', $logMsg, FILE_APPEND);
        }

        $this->view('auth.forgot_password', [
            'success' => 'If an account exists with that email, you will receive a password reset link.'
        ], 'auth');
    }

    // ── GET /reset-password/{token} ───────────────────────────
    public function resetForm(array $params): void
    {
        $token = $params['token'] ?? '';
        $reset = $this->resetModel->findValid($token);

        if (!$reset) {
            $this->view('auth.forgot_password', [
                'error' => 'Password reset link is invalid or has expired.'
            ], 'auth');
            return;
        }

        $this->view('auth.reset_password', ['token' => $token], 'auth');
    }

    // ── POST /reset-password/{token} ──────────────────────────
    public function reset(array $params): void
    {
        $this->validateCsrf();

        $token    = $params['token'] ?? '';
        $password = $this->input('password', '');
        $confirm  = $this->input('password_confirmation', '');
        $reset    = $this->resetModel->findValid($token);

        if (!$reset) {
            $this->view('auth.forgot_password', [
                'error' => 'Password reset link is invalid or has expired.'
            ], 'auth');
            return;
        }

        if (strlen($password) < 8) {
            $this->view('auth.reset_password', [
                'token' => $token,
                'error' => 'Password must be at least 8 characters.'
            ], 'auth');
            return;
        }

        if ($password !== $confirm) {
            $this->view('auth.reset_password', [
                'token' => $token,
                'error' => 'Passwords do not match.'
            ], 'auth');
            return;
        }

        $user = $this->userModel->findByEmail($reset['email']);
        if ($user) {
            $this->userModel->update($user['id'], [
                'password' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            ]);
            $this->resetModel->delete($token);
        }

        $this->view('auth.login', [
            'success' => 'Password has been reset successfully. You can now log in.'
        ], 'auth');
    }
}
