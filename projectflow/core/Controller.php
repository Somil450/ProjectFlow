<?php

declare(strict_types=1);

namespace Core;

/**
 * Base Controller with view rendering helpers
 */
abstract class Controller
{
    /**
     * Render a view with the main layout
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        // Extract data into local variables
        extract($data);

        // Capture view content
        ob_start();
        $viewFile = BASE_PATH . '/app/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View '{$view}' not found at {$viewFile}");
        }
        include $viewFile;
        $content = ob_get_clean();

        // Render layout
        $layoutFile = BASE_PATH . '/app/views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Return a JSON response (for API)
     */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Redirect to a URL
     */
    protected function redirect(string $url, int $status = 302): void
    {
        header('Location: ' . $url, true, $status);
        exit;
    }

    /**
     * Get the authenticated user
     */
    protected function auth(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated(): bool
    {
        return isset($_SESSION['user']);
    }

    /**
     * Require authentication - redirect to login if not authenticated
     */
    protected function requireAuth(): array
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }
        return $_SESSION['user'];
    }

    /**
     * Require a specific role
     */
    protected function requireRole(string ...$roles): void
    {
        $user = $this->requireAuth();
        if (!in_array($user['role'] ?? '', $roles)) {
            http_response_code(403);
            include BASE_PATH . '/app/views/errors/403.php';
            exit;
        }
    }

    /**
     * Set flash message
     */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * Get and clear flash message
     */
    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    /**
     * Validate CSRF token
     */
    protected function validateCsrf(): void
    {
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            $this->json(['error' => 'CSRF token mismatch'], 419);
        }
    }

    /**
     * Get POST input sanitized
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    /**
     * Get all POST data
     */
    protected function all(): array
    {
        return $_POST;
    }
}
