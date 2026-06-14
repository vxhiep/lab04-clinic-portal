<?php
namespace App\Controllers;

class AppointmentController {
    // In-list validation danh sách chuyên khoa hợp lệ
    private array $allowedSpecialties = ['pediatrics', 'cardiology', 'dermatology', 'internal_medicine'];

    public function index(): void {
        view('appointments/index', [
            'view' => 'appointments/index',
            'items' => $this->loadAppointments(),
        ]);
    }

    public function create(): void {
        view('appointments/create', [
            'view' => 'appointments/create',
            'old' => flash_get('old', []),
            'errors' => flash_get('errors', []),
            'specialties' => $this->allowedSpecialties
        ]);
    }

    public function store(): void {
        // Đọc dữ liệu an toàn bằng cách trim space và bọc giá trị mặc định tránh lỗi khuyết thuộc tính
        $data = [
            'patient_name' => trim($_POST['patient_name'] ?? ''),
            'email'        => trim($_POST['email'] ?? ''),
            'phone'        => trim($_POST['phone'] ?? ''),
            'specialty'    => trim($_POST['specialty'] ?? ''),
            'symptoms'     => trim($_POST['symptoms'] ?? ''),
            'website'      => trim($_POST['website'] ?? ''), // Trường bẫy Bot (Honeypot)
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {
            flash_set('errors', $errors);
            // Giữ lại dữ liệu cũ đã nhập đúng (Old input)
            flash_set('old', [
                'patient_name' => $data['patient_name'],
                'email'        => $data['email'],
                'phone'        => $data['phone'],
                'specialty'    => $data['specialty'],
                'symptoms'     => $data['symptoms'],
            ]);
            redirect('/appointments/create');
        }

        $this->saveAppointment($data);
        $_SESSION['last_appointment_submit_at'] = time();

        flash_set('success', 'Đã đặt lịch khám trực tuyến thành công! Hệ thống đã kích hoạt PRG để chuyển hướng an toàn.');
        redirect('/appointments');
    }

    private function validate(array $data): array {
        $errors = [];

        // 1. Kiểm tra Honeypot: Nếu field này chứa giá trị chứng tỏ request do Bot tự động điền bừa
        if ($data['website'] !== '') {
            $errors['_global'] = 'Hệ thống từ chối xử lý request vì phát hiện dấu hiệu Spam tự động (Bot Detected).';
        }

        // 2. Kiểm tra Rate Limit theo Session: Ngăn chặn Spam bấm gửi liên tục
        $lastSubmit = $_SESSION['last_appointment_submit_at'] ?? 0;
        if ($lastSubmit && (time() - $lastSubmit < 5)) {
            $errors['_global'] = 'Bạn thao tác quá nhanh. Vui lòng đợi vài giây giữa các lần đặt lịch hẹn.';
        }

        // 3. Validation dữ liệu nghiệp vụ
        if ($data['patient_name'] === '') {
            $errors['patient_name'] = 'Vui lòng điền họ tên bệnh nhân.';
        } elseif (mb_strlen($data['patient_name']) < 2) {
            $errors['patient_name'] = 'Họ tên bệnh nhân phải chứa ít nhất 2 ký tự.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Vui lòng cung cấp địa chỉ email liên hệ.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Định dạng email không hợp lệ (Ví dụ hợp lệ: nguyenan@example.com).';
        }

        if ($data['phone'] === '') {
            $errors['phone'] = 'Vui lòng cung cấp số điện thoại nhận lịch hẹn.';
        } elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại không đúng định dạng (Chỉ cho phép số, dấu +, dấu - hoặc khoảng trắng, dài từ 9-15 số).';
        }

        if ($data['specialty'] === '' || !in_array($data['specialty'], $this->allowedSpecialties, true)) {
            $errors['specialty'] = 'Vui lòng lựa chọn chuyên khoa phòng khám hợp lệ.';
        }

        if ($data['symptoms'] !== '' && mb_strlen($data['symptoms']) > 300) {
            $errors['symptoms'] = 'Mô tả triệu chứng quá dài (Vui lòng tóm tắt dưới 300 ký tự).';
        }

        return $errors;
    }

    private function storageFile(): string {
        return __DIR__ . '/../../storage/appointments.json';
    }

    private function loadAppointments(): array {
        $file = $this->storageFile();
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
        $json = file_get_contents($file);
        return json_decode($json, true) ?: [];
    }

    private function saveAppointment(array $data): void {
        $items = $this->loadAppointments();
        $items[] = [
            'id'           => 'APT' . str_pad((string)(count($items) + 1), 3, '0', STR_PAD_LEFT),
            'patient_name' => $data['patient_name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'],
            'specialty'    => $data['specialty'],
            'symptoms'     => $data['symptoms'],
            'created_at'   => date('Y-m-d H:i:s'),
        ];
        file_put_contents($this->storageFile(), json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}