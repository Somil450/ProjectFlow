<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Requires super_admin role — redirects or 403 for non-admins
 */
class AdminMiddleware
{
    public function handle(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'super_admin') {
            http_response_code(403);
            include BASE_PATH . '/app/views/errors/403.php';
            exit;
        }
    }
}
