<?php

require_once __DIR__ . '/config/config.php';

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/php-error.log');

set_exception_handler(function ($e) {
    error_log('Uncaught exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo '<pre>Uncaught exception: ' . htmlspecialchars($e->getMessage()) . '\nIn ' . htmlspecialchars($e->getFile()) . ':' . $e->getLine() . '</pre>';
    exit;
});

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    $message = sprintf('PHP Error [%d]: %s in %s:%d', $errno, $errstr, $errfile, $errline);
    error_log($message);
    http_response_code(500);
    echo '<pre>' . htmlspecialchars($message) . '</pre>';
    exit;
});

date_default_timezone_set(APP_TIMEZONE);
require_once __DIR__ . '/config/database.php';

// Models
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/ScheduleModel.php';
require_once __DIR__ . '/models/TaskModel.php';
require_once __DIR__ . '/models/TimeLogModel.php';
require_once __DIR__ . '/models/NoteModel.php';

// Controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/ScheduleController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/controllers/TrackerController.php';
require_once __DIR__ . '/controllers/CalendarController.php';
require_once __DIR__ . '/controllers/ReportController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/NoteController.php';
// Note: OtherControllers.php was removed - all controllers have individual files

// Helpers
require_once __DIR__ . '/auth/Auth.php';
require_once __DIR__ . '/auth/helpers.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}
