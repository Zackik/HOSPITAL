<?php
declare(strict_types=1);

// Base URL of the application (adjust to your local/prod environment)
define('BASE_URL', '/hms/public');

// App name
define('APP_NAME', 'HMS - Hospital Management System');

// Absolute filesystem paths
define('APP_ROOT', dirname(__DIR__));
define('VIEW_PATH', APP_ROOT . '/app/views');

// Session lifetime (seconds)
define('SESSION_LIFETIME', 3600);

error_reporting(E_ALL);
ini_set('display_errors', '0'); // never display raw errors in "production" views
ini_set('log_errors', '1');
