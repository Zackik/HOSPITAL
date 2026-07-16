<?php
declare(strict_types=1);

// Secure session cookie settings (set BEFORE session_start).
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,   // block JS access to the cookie (XSS mitigation)
    'samesite' => 'Lax',  // CSRF mitigation
    // 'secure' => true,   // enable when served over HTTPS
]);
session_start();

require dirname(__DIR__) . '/config/config.php';

// Autoload App\ classes (PSR-4-ish, no Composer needed for this project).
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    // App\Controllers\PatientController -> app/controllers/PatientController.php
    // App\Models\Patient               -> app/models/Patient.php
    // App\Core\Router                  -> app/core/Router.php
    $parts = explode('\\', substr($class, strlen($prefix))); // [Controllers, PatientController]
    $parts[0] = strtolower($parts[0]);
    $path = APP_ROOT . '/app/' . implode('/', $parts) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

use App\Core\Router;

$router = new Router();
require APP_ROOT . '/routes/web.php'; // registers routes on $router

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
