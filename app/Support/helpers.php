<?php

// Ngăn chặn tấn công XSS bằng cách escape output khi render ra HTML
function h(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Chuyển hướng trang nhanh
function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

// Thiết lập thông báo Flash (chỉ tồn tại qua 1 lần redirect)
function flash_set(string $key, mixed $value): void {
    $_SESSION['_flash'][$key] = $value;
}

// Lấy thông báo Flash và xóa ngay lập tức
function flash_get(string $key, mixed $default = null): mixed {
    $value = $_SESSION['_flash'][$key] ?? $default;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

// Kiểm tra trạng thái đăng nhập
function is_logged_in(): bool {
    return isset($_SESSION['doctor_id']);
}

// Bảo vệ các tuyến đường yêu cầu đăng nhập
function require_login(): void {
    if (!is_logged_in()) {
        flash_set(
            'error',
            'Hệ thống bảo mật: Vui lòng đăng nhập để truy cập Dashboard phòng khám.'
        );
        redirect('/login');
    }
}

// Kiểm tra phiên làm việc hết hạn (Idle Timeout)
function check_session_timeout(): void {
    $idleLimit = 15 * 60; // 15 phút. Bạn có thể đổi thành 30 để dễ demo bài test T15

    if (!isset($_SESSION['doctor_id'])) {
        return;
    }

    $lastActivity = $_SESSION['last_activity_at'] ?? time();

    if (time() - $lastActivity > $idleLimit) {
        logout_clean();
        session_start();

        flash_set(
            'error',
            'Phiên làm việc của bác sĩ đã hết hạn do lâu không thao tác. Vui lòng đăng nhập lại.'
        );

        redirect('/login');
    }

    $_SESSION['last_activity_at'] = time();
}

// Ngăn chặn Session Hijacking cơ bản bằng cách gắn ngữ cảnh User-Agent
function check_session_context(): void {
    if (!isset($_SESSION['doctor_id'])) {
        return;
    }

    $currentAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $savedAgent = $_SESSION['user_agent'] ?? '';

    if ($savedAgent !== '' && $savedAgent !== $currentAgent) {
        logout_clean();
        session_start();

        flash_set(
            'error',
            'Cảnh báo bảo mật: Phát hiện thay đổi thiết bị trình duyệt đột ngột.'
        );

        redirect('/login');
    }
}

// Hủy phiên sạch hoàn toàn
// (Hủy mảng, hủy cookie trình duyệt, hủy session trên server)
function logout_clean(): void {
    $_SESSION = [];

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

// Hàm render view lồng vào layout chung
function view(string $view, array $data = []): void {
    extract($data);
    require __DIR__ . '/../../views/layout.php';
}

function view_path(string $view): string {
    return __DIR__ . '/../../views/' . $view . '.php';
}