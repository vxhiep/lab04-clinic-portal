<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AppointmentController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;

// Kiểm tra môi trường để bật thuộc tính Secure cho Cookie nếu chạy HTTPS
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

session_name('CLINIC_SESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps, // HTTP local: false, HTTPS production: true
    'httponly' => true,   // Chặn mã độc script đọc trộm Cookie
    'samesite' => 'Lax',  // Phòng ngừa tấn công CSRF cơ bản
]);
session_start();

// Kiểm tra vòng đời và ngữ cảnh an toàn của phiên
check_session_timeout();
check_session_context();

$router = new Router();

// Khai báo tập trung danh sách Route của hệ thống phòng khám
$router->get('/', [HomeController::class, 'index']);
$router->get('/appointments', [AppointmentController::class, 'index']);
$router->get('/appointments/create', [AppointmentController::class, 'create']);
$router->post('/appointments', [AppointmentController::class, 'store']);

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'handleLogin']);
$router->post('/logout', [AuthController::class, 'logout']); // Bắt buộc dùng POST

$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/session-demo', [DashboardController::class, 'sessionDemo']);

$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));