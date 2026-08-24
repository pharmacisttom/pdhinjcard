<?php
require __DIR__ . '/../vendor/autoload.php';
session_start();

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
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// Routes Definition

// Home -> Dashboard
$router->get('/', [App\Controllers\DashboardController::class, 'index']);
$router->get('/dashboard', [App\Controllers\DashboardController::class, 'index']);

// Auth
$router->get('/login', [App\Controllers\AuthController::class, 'loginForm']);
$router->post('/login', [App\Controllers\AuthController::class, 'login']);
$router->get('/logout', [App\Controllers\AuthController::class, 'logout']);

// Patient
$router->get('/patient/search', [App\Controllers\PatientController::class, 'searchPage']);
$router->get('/api/patient/search', [App\Controllers\PatientController::class, 'searchApi']);
$router->get('/api/patient/{hn}', [App\Controllers\PatientController::class, 'getPatientApi']);

// Injection Card
$router->get('/injection/create', [App\Controllers\InjectionCardController::class, 'createPage']);
$router->post('/api/injection/schedule-preview', [App\Controllers\InjectionCardController::class, 'previewScheduleApi']);
$router->post('/api/injection/card', [App\Controllers\InjectionCardController::class, 'createCardApi']);

$router->get('/injection/record', [App\Controllers\InjectionCardController::class, 'recordPage']);
$router->post('/api/injection/record', [App\Controllers\InjectionCardController::class, 'recordApi']);

// Drug Master
$router->get('/drug', [App\Controllers\DrugMasterController::class, 'index']);
$router->post('/api/drug/save', [App\Controllers\DrugMasterController::class, 'saveApi']);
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
$router->get('/audit-log', [App\Controllers\AuditLogController::class, 'index']);

// Settings
$router->post('/api/settings/save', [App\Controllers\SystemSettingsController::class, 'saveApi']);

// Dispatch
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
