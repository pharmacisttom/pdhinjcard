<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}
require_once __DIR__ . '/../app/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader for classes (App namespace -> app directory)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;

try {
    $router = new Router();

    // Routes Definition

    // Home -> Dashboard
    $router->get('/', [App\Controllers\DashboardController::class, 'index']);
    $router->get('/dashboard', [App\Controllers\DashboardController::class, 'index']);

    // Auth
    $router->get('/login', [App\Controllers\AuthController::class, 'loginForm']);
    $router->post('/login', [App\Controllers\AuthController::class, 'login']);
    $router->get('/register', [App\Controllers\AuthController::class, 'registerForm']);
    $router->post('/register', [App\Controllers\AuthController::class, 'register']);
    $router->get('/logout', [App\Controllers\AuthController::class, 'logout']);
    $router->get('/pdpa', [App\Controllers\AuthController::class, 'pdpaPage']);

    // Patient
    $router->get('/patient/search', [App\Controllers\PatientController::class, 'searchPage']);
    $router->get('/api/patient/search', [App\Controllers\PatientController::class, 'searchApi']);
    $router->get('/api/patient/{hn}', [App\Controllers\PatientController::class, 'getPatientApi']);

    // Injection Card
    $router->get('/injection/create', [App\Controllers\InjectionCardController::class, 'createPage']);
    $router->post('/api/injection/schedule-preview', [App\Controllers\InjectionCardController::class, 'previewScheduleApi']);
    $router->post('/api/injection/card', [App\Controllers\InjectionCardController::class, 'createCardApi']);

    // Injection Record
    $router->get('/injection/record', [App\Controllers\InjectionCardController::class, 'recordPage']);
    $router->post('/api/injection/record', [App\Controllers\InjectionCardController::class, 'recordApi']);

    // Drug Master
    $router->get('/drug', [App\Controllers\DrugMasterController::class, 'index']);
    $router->post('/api/drug/save', [App\Controllers\DrugMasterController::class, 'saveApi']);
    $router->post('/api/drug/delete', [App\Controllers\DrugMasterController::class, 'deleteApi']);
    $router->get('/api/drug/search-his', [App\Controllers\DrugMasterController::class, 'searchHisApi']);

    // Calendar
    $router->get('/calendar', [App\Controllers\CalendarController::class, 'index']);
    $router->get('/api/calendar/events', [App\Controllers\CalendarController::class, 'eventsApi']);

    // No Show
    $router->get('/noshow', [App\Controllers\NoShowController::class, 'index']);
    $router->post('/api/noshow/update', [App\Controllers\NoShowController::class, 'updateApi']);

    // Reports
    $router->get('/reports', [App\Controllers\ReportController::class, 'index']);

    // Print
    $router->get('/print', [App\Controllers\PrintController::class, 'indexPage']);
    $router->get('/print/card/{id}', [App\Controllers\PrintController::class, 'printCard']);
    $router->get('/api/patient/{hn}/cards', [App\Controllers\PatientController::class, 'getPatientCardsApi']);

    // Users & Profile
    $router->get('/profile', [App\Controllers\ProfileController::class, 'index']);
    $router->post('/api/profile/password', [App\Controllers\ProfileController::class, 'updatePasswordApi']);

    // Users & Audit Log
    $router->get('/users', [App\Controllers\UserController::class, 'index']);
    $router->post('/api/users/save', [App\Controllers\UserController::class, 'saveApi']);
    $router->post('/api/users/delete', [App\Controllers\UserController::class, 'deleteApi']);
    $router->get('/audit-log', [App\Controllers\AuditLogController::class, 'index']);

    // Settings
    $router->post('/api/settings/save', [App\Controllers\SystemSettingsController::class, 'saveApi']);

    // Dispatch
    $router->dispatch();

} catch (\Throwable $e) {
    http_response_code(500);
    echo "<div style='font-family: sans-serif; padding: 25px; background: #fff1f2; border: 1px solid #fda4af; border-radius: 8px; margin: 30px auto; max-width: 800px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);'>";
    echo "<h3 style='color: #be123c; margin-top: 0;'><i class='fas fa-exclamation-triangle'></i> ข้อผิดพลาดของระบบ (Application Error)</h3>";
    echo "<p style='font-size: 15px; color: #1e293b;'><strong>รายละเอียด:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p style='font-size: 13px; color: #64748b;'><strong>ตำแหน่งไฟล์:</strong> " . htmlspecialchars($e->getFile()) . " (บรรทัดที่ <strong>" . $e->getLine() . "</strong>)</p>";
    echo "<hr style='border: 0; border-top: 1px solid #fecdd3; margin: 15px 0;'>";
    echo "<pre style='background: #ffffff; padding: 12px; border-radius: 6px; overflow-x: auto; font-size: 12px; color: #334155; line-height: 1.5; border: 1px solid #e2e8f0;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
}
