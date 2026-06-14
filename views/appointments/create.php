<h2>Đăng ký Đặt lịch hẹn Khám bệnh trực tuyến</h2>
<p>Vui lòng điền thông tin chính xác. Server phòng khám sẽ chạy tác vụ xác thực toàn diện trước khi lưu lịch khám.</p>

<?php if (!empty($errors['_global'])): ?>
    <div class="alert error"><?= h($errors['_global']) ?></div>
<?php endif; ?>

<form method="post" action="/appointments" class="card">
    <div class="grid">
        <div class="form-group">
            <label>Họ và tên Bệnh nhân <span style="color:red">*</span></label>
            <input type="text" name="patient_name" value="<?= h($old['patient_name'] ?? '') ?>" placeholder="Ví dụ: Nguyễn Văn An">
            <?php if (!empty($errors['patient_name'])): ?>
                <div class="error-text"><?= h($errors['patient_name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Chuyên khoa cần khám tư vấn <span style="color:red">*</span></label>
            <select name="specialty">
                <option value="">-- Chọn chuyên khoa phòng khám --</option>
                <option value="pediatrics" <?= (($old['specialty'] ?? '') === 'pediatrics') ? 'selected' : '' ?>>Nhi khoa</option>
                <option value="cardiology" <?= (($old['specialty'] ?? '') === 'cardiology') ? 'selected' : '' ?>>Tim mạch học</option>
                <option value="dermatology" <?= (($old['specialty'] ?? '') === 'dermatology') ? 'selected' : '' ?>>Da liễu</option>
                <option value="internal_medicine" <?= (($old['specialty'] ?? '') === 'internal_medicine') ? 'selected' : '' ?>>Nội tổng quát</option>
            </select>
            <?php if (!empty($errors['specialty'])): ?>
                <div class="error-text"><?= h($errors['specialty']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid">
        <div class="form-group">
            <label>Địa chỉ Email bệnh nhân <span style="color:red">*</span></label>
            <input type="text" name="email" value="<?= h($old['email'] ?? '') ?>" placeholder="an.nguyen@example.com">
            <?php if (!empty($errors['email'])): ?>
                <div class="error-text"><?= h($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Số điện thoại liên lạc <span style="color:red">*</span></label>
            <input type="text" name="phone" value="<?= h($old['phone'] ?? '') ?>" placeholder="0901234567">
            <?php if (!empty($errors['phone'])): ?>
                <div class="error-text"><?= h($errors['phone']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-group">
        <label>Mô tả ngắn triệu chứng lâm sàng bệnh lý</label>
        <textarea name="symptoms" placeholder="Ghi chú rõ tình trạng sức khỏe hiện tại của bạn để bác sĩ nắm bắt trước..."><?= h($old['symptoms'] ?? '') ?></textarea>
        <?php if (!empty($errors['symptoms'])): ?>
            <div class="error-text"><?= h($errors['symptoms']) ?></div>
        <?php endif; ?>
    </div>

    <div class="honeypot">
        <label>Website cá nhân</label>
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <button class="btn primary" type="submit">Xác nhận Đặt lịch khám</button>
    <a class="btn secondary" href="/appointments">Quay lại danh sách</a>
</form>