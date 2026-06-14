<?php
namespace App\Controllers;

class DashboardController {
    public function index(): void {
        require_login(); // Khóa an toàn ngăn chặn khách chưa đăng nhập truy cập trái phép
        view('dashboard', ['view' => 'dashboard']);
    }

    public function sessionDemo(): void {
        require_login();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'session_status'   => 'Authenticated',
            'doctor_id'        => $_SESSION['doctor_id'] ?? null,
            'doctor_name'      => $_SESSION['doctor_name'] ?? null,
            'doctor_role'      => $_SESSION['doctor_role'] ?? null,
            'login_timestamp'  => date('Y-m-d H:i:s', $_SESSION['login_at'] ?? time()),
            'last_active_at'   => date('Y-m-d H:i:s', $_SESSION['last_activity_at'] ?? time()),
            'cookie_name_used' => session_name(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}