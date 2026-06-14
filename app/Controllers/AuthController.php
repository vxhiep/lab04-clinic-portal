<?php
namespace App\Controllers;

class AuthController {
    private array $doctors;

    public function __construct() {
        // Tài khoản bác sĩ Demo được băm mật khẩu chuẩn mã hóa công nghiệp
        $this->doctors = [
            'bacsi@phongkham.com' => [
                'id'            => 99,
                'name'          => 'BS. Vũ Xuân Hiệp',
                'role'          => 'Chuyên gia Tim mạch',
                'password_hash' => password_hash('phongkham2026', PASSWORD_DEFAULT),
            ]
        ];
    }

    public function login(): void {
        if (is_logged_in()) {
            redirect('/dashboard');
        }

        view('auth/login', [
            'view'   => 'auth/login',
            'old'    => flash_get('old', []),
            'errors' => flash_get('errors', []),
        ]);
    }

    public function handleLogin(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors   = [];

        if ($email === '') {
            $errors['email'] = 'Vui lòng điền email bác sĩ.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Định dạng email tài khoản không hợp lệ.';
        }

        if ($password === '') {
            $errors['password'] = 'Vui lòng cung cấp mật khẩu bảo mật.';
        }

        $doctor = $this->doctors[$email] ?? null;
        if (empty($errors) && (!$doctor || !password_verify($password, $doctor['password_hash']))) {
            $errors['password'] = 'Tài khoản email bác sĩ hoặc mật khẩu không chính xác trên hệ thống.';
        }

        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', ['email' => $email]);
            redirect('/login');
        }

        // ĐIỂM QUAN TRỌNG NHẤT: Đổi Session ID sau khi định danh thành công để chống Session Fixation
        session_regenerate_id(true);

        $_SESSION['doctor_id']       = $doctor['id'];
        $_SESSION['doctor_name']     = $doctor['name'];
        $_SESSION['doctor_role']     = $doctor['role'];
        $_SESSION['login_at']        = time();
        $_SESSION['last_activity_at'] = time();
        $_SESSION['user_agent']      = $_SERVER['HTTP_USER_AGENT'] ?? '';

        flash_set('success', 'Xác thực thành công. Chào mừng Bác sĩ quay trở lại phiên làm việc!');
        redirect('/dashboard');
    }

    public function logout(): void {
        logout_clean();
        
        // Mở lại session mới ngắn hạn chỉ nhằm mục đích truyền thông tin Flash thông báo ra ngoài màn hình login
        session_start();
        flash_set('success', 'Hệ thống đã xóa sạch cookie và dữ liệu phiên làm việc. Đăng xuất an toàn thành công.');
        redirect('/login');
    }
}