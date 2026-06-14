<h2>Bác sĩ Dashboard Trung tâm điều hành</h2>
<div class="card" style="background: #f8fafc; border-left: 6px solid #0284c7;">
    <h3>Xin chào, Thầy thuốc / Bác sĩ: <?= h($_SESSION['doctor_name'] ?? '') ?></h3>
    <p>Chức danh nghiệp vụ: <strong><?= h($_SESSION['doctor_role'] ?? '') ?></strong></p>
</div>

<div class="grid">
    <div class="card">
        <h4>Trạng thái Phiên làm việc (Session Info)</h4>
        <p>Thời điểm đăng nhập: <span style="color:#0284c7; font-weight:700;"><?= h(date('Y-m-d H:i:s', $_SESSION['login_at'] ?? time())) ?></span></p>
        <p>Hoạt động cuối cùng: <span><?= h(date('Y-m-d H:i:s', $_SESSION['last_activity_at'] ?? time())) ?></span></p>
        <p>Giới hạn tự động khóa: <strong>15 phút không thao tác</strong></p>
        <a class="btn primary" href="/session-demo" target="_blank">Xem dữ liệu Debug cấu trúc Session JSON</a>
    </div>

    <div class="card">
        <h4>Cấu hình Bảo mật Token Cookie hiện hành</h4>
        <ul>
            <li><strong>HttpOnly flag:</strong> <span style="color:green; font-weight:700;">ĐANG BẬT</span> (Chặn đứng script ăn cắp cookie)</li>
            <li><strong>SameSite flag:</strong> <span style="color:green; font-weight:700;">Lax</span> (Triệt tiêu rủi ro request chéo trang độc hại)</li>
            <li><strong>User-Agent Binding:</strong> Khớp khớp thông số nhận diện chuỗi thiết bị</li>
        </ul>
    </div>
</div>