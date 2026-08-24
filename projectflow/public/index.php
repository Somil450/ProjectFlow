<?php

declare(strict_types=1);

// ============================================================
// ProjectFlow Front Controller
// ============================================================

define('BASE_PATH', dirname(__DIR__));
define('START_TIME', microtime(true));

// ── Autoload ─────────────────────────────────────────────────
require_once BASE_PATH . '/vendor/autoload.php';

// ── Environment ───────────────────────────────────────────────
$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->safeLoad();

// ── Session ───────────────────────────────────────────────────
$sessionName = env('SESSION_NAME', 'projectflow_session');
session_name($sessionName);
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');
if (env('APP_ENV') === 'production') {
    ini_set('session.cookie_secure', '1');
}
session_start();

// ── Error Handling ────────────────────────────────────────────
if (env('APP_DEBUG') === true) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

set_exception_handler(function (\Throwable $e) {
    error_log($e->getMessage() . "\n" . $e->getTraceAsString());
    if (env('APP_DEBUG') === true) {
        echo '<pre>' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        http_response_code(500);
        if (file_exists(BASE_PATH . '/app/views/errors/500.php')) {
            include BASE_PATH . '/app/views/errors/500.php';
        } else {
            echo '<h1>500 Internal Server Error</h1>';
        }
    }
    exit;
});

// ── Serve static files for built-in server ───────────────────
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . $_SERVER['REQUEST_URI'];
    $file = strtok($file, '?');
    if (is_file($file)) {
        return false; // serve static file
    }
}

// ── Router ────────────────────────────────────────────────────
$router = new \Core\Router();

require_once BASE_PATH . '/routes/web.php';
require_once BASE_PATH . '/routes/api.php';

// ── Dispatch ──────────────────────────────────────────────────
$method = $_SERVER['REQUEST_METHOD'];
$uri    = $_SERVER['REQUEST_URI'] ?? '/';

$router->dispatch($method, $uri);
