<?php

declare(strict_types=1);

if (!function_exists('env')) {
    /**
     * Get environment variable value
     */
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false) {
            return $default;
        }
        return match (strtolower((string)$value)) {
            'true', '(true)'   => true,
            'false', '(false)' => false,
            'null', '(null)'   => null,
            'empty', '(empty)' => '',
            default            => $value,
        };
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML special characters (XSS protection)
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Generate and return CSRF token
     */
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Output a hidden CSRF input field
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to a URL
     */
    function redirect(string $url, int $code = 302): never
    {
        header('Location: ' . $url, true, $code);
        exit;
    }
}

if (!function_exists('auth')) {
    /**
     * Get authenticated user from session
     */
    function auth(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('isAuth')) {
    /**
     * Check if user is authenticated
     */
    function isAuth(): bool
    {
        return isset($_SESSION['user']);
    }
}

if (!function_exists('old')) {
    /**
     * Get old input value (after validation failure)
     */
    function old(string $key, mixed $default = ''): string
    {
        return e($_SESSION['old_input'][$key] ?? $default);
    }
}

if (!function_exists('flash')) {
    /**
     * Set or get flash message
     */
    function flash(string $type = '', string $message = ''): ?array
    {
        if ($type && $message) {
            $_SESSION['flash'] = compact('type', 'message');
            return null;
        }
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}

if (!function_exists('asset')) {
    /**
     * Generate URL to a public asset
     */
    function asset(string $path): string
    {
        $base = rtrim(env('APP_URL', ''), '/');
        return $base . '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * Generate application URL
     */
    function url(string $path = ''): string
    {
        $base = rtrim(env('APP_URL', ''), '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('formatDate')) {
    /**
     * Format a date string
     */
    function formatDate(?string $date, string $format = 'M d, Y'): string
    {
        if (!$date) return '—';
        try {
            $dt = new \DateTime($date);
            return $dt->format($format);
        } catch (\Exception $e) {
            return $date;
        }
    }
}

if (!function_exists('timeAgo')) {
    /**
     * Format a datetime as "X time ago"
     */
    function timeAgo(string $datetime): string
    {
        $now  = new \DateTime();
        $past = new \DateTime($datetime);
        $diff = $now->diff($past);

        if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
        if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
        if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
        if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
        if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
        return 'just now';
    }
}

if (!function_exists('isOverdue')) {
    /**
     * Check if a due date is in the past
     */
    function isOverdue(?string $dueDate): bool
    {
        if (!$dueDate) return false;
        return strtotime($dueDate) < time();
    }
}

if (!function_exists('priorityBadge')) {
    /**
     * Get Bootstrap badge class for task priority
     */
    function priorityBadge(string $priority): string
    {
        return match (strtolower($priority)) {
            'critical' => 'danger',
            'high'     => 'warning',
            'medium'   => 'primary',
            'low'      => 'secondary',
            default    => 'secondary',
        };
    }
}

if (!function_exists('statusBadge')) {
    /**
     * Get Bootstrap badge class for task/project status
     */
    function statusBadge(string $status): string
    {
        return match (strtolower($status)) {
            'done', 'completed', 'active' => 'success',
            'in progress', 'in_progress'  => 'primary',
            'in review', 'in_review'      => 'info',
            'to do', 'todo', 'planning'   => 'warning',
            'backlog'                     => 'secondary',
            'on hold'                     => 'warning',
            'archived'                    => 'dark',
            default                       => 'secondary',
        };
    }
}

if (!function_exists('avatarUrl')) {
    /**
     * Get avatar URL for a user
     */
    function avatarUrl(?string $avatar, string $name = 'U'): string
    {
        if ($avatar && file_exists(BASE_PATH . '/storage/uploads/avatars/' . $avatar)) {
            return url('storage/uploads/avatars/' . $avatar);
        }
        $initials = strtoupper(substr($name, 0, 1));
        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=6366f1&color=fff&size=40';
    }
}

if (!function_exists('truncate')) {
    /**
     * Truncate a string to a given length
     */
    function truncate(string $str, int $length = 100, string $suffix = '...'): string
    {
        if (mb_strlen($str) <= $length) return $str;
        return mb_substr($str, 0, $length) . $suffix;
    }
}

if (!function_exists('generateSlug')) {
    /**
     * Generate a URL-friendly slug
     */
    function generateSlug(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', trim($text));
        return $text;
    }
}

if (!function_exists('generateKey')) {
    /**
     * Generate a project key (e.g., "My Project" -> "MP")
     */
    function generateKey(string $name): string
    {
        $words = preg_split('/\s+/', strtoupper(trim($name)));
        if (count($words) === 1) {
            return strtoupper(substr($name, 0, 3));
        }
        return implode('', array_map(fn($w) => $w[0], array_slice($words, 0, 4)));
    }
}

if (!function_exists('logActivity')) {
    /**
     * Log an activity to the activity log
     */
    function logActivity(int $userId, string $type, string $description, ?int $workspaceId = null, ?int $projectId = null, ?int $taskId = null): void
    {
        try {
            $db = \Core\Database::getInstance();
            $db->insert(
                "INSERT INTO activities (user_id, type, description, workspace_id, project_id, task_id, created_at) VALUES (?,?,?,?,?,?,NOW())",
                [$userId, $type, $description, $workspaceId, $projectId, $taskId]
            );
        } catch (\Exception $e) {
            error_log('logActivity failed: ' . $e->getMessage());
        }
    }
}

if (!function_exists('createNotification')) {
    /**
     * Create a notification for a user
     */
    function createNotification(int $userId, string $type, string $title, string $message, string $link = ''): void
    {
        try {
            $db = \Core\Database::getInstance();
            $db->insert(
                "INSERT INTO notifications (user_id, type, title, message, link, is_read, created_at) VALUES (?,?,?,?,?,0,NOW())",
                [$userId, $type, $title, $message, $link]
            );
        } catch (\Exception $e) {
            error_log('createNotification failed: ' . $e->getMessage());
        }
    }
}

if (!function_exists('formatBytes')) {
    /**
     * Format bytes as human-readable string
     */
    function formatBytes(int $bytes, int $precision = 1): string
    {
        $units = ['B','KB','MB','GB'];
        $bytes = max($bytes, 0);
        $pow   = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow   = min($pow, count($units) - 1);
        return round($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
    }
}
