<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// ── Autoloader ────────────────────────────────────────────────────────
spl_autoload_register(function (string $class): void {
    $map = [
        'App\\Core\\'        => BASE_PATH . '/app/core/',
        'App\\Controllers\\' => BASE_PATH . '/app/controllers/',
        'App\\Models\\'      => BASE_PATH . '/app/models/',
        'App\\Middleware\\'  => BASE_PATH . '/app/middleware/',
        'App\\Services\\'    => BASE_PATH . '/app/services/',
        'App\\Helpers\\'     => BASE_PATH . '/app/helpers/',
    ];

    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});

// ── Bootstrap ─────────────────────────────────────────────────────────
$config = require BASE_PATH . '/config/app.php';
date_default_timezone_set($config['timezone']);

// Global config() helper
function config(string $key, mixed $default = null): mixed {
    global $config;
    return $config[$key] ?? $default;
}

if ($config['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => false,   // set true in production with HTTPS
    'httponly' => true,
    'samesite' => 'Lax',
]);

// ── Route dispatch ────────────────────────────────────────────────────
$router = new \App\Core\Router();
require BASE_PATH . '/routes/web.php';

// Decode URL-encoded URI (handles %20 spaces in folder name)
$uri = urldecode($_SERVER['REQUEST_URI']);

// Strip the base path so the router only sees the route portion
$possibleBases = [
    '/Student App/public',
    '/Student%20App/public',
];
foreach ($possibleBases as $base) {
    $decoded = urldecode($base);
    if (str_starts_with($uri, $decoded)) {
        $uri = substr($uri, strlen($decoded));
        break;
    }
}

$uri = '/' . ltrim($uri, '/');

// Strip query string
$uri = strtok($uri, '?');

$router->dispatch($uri, $_SERVER['REQUEST_METHOD']);
