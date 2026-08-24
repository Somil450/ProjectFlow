<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Requires authenticated session — redirects to login if not authenticated
 */
class AuthMiddleware
{
    public function handle(): void
    {
        if (empty($_SESSION['user'])) {
            $redirect = $_SERVER['REQUEST_URI'] ?? '/dashboard';
            $_SESSION['intended'] = $redirect;
            header('Location: /login');
            exit;
        }

        // Check if account is still active
        if (isset($_SESSION['user']['is_active']) && !$_SESSION['user']['is_active']) {
            session_destroy();
            header('Location: /login?error=deactivated');
            exit;
        }
    }
}
