<div style="max-width: 450px; margin: 40px auto;">
    <h2>Hệ thống Đăng nhập Bác sĩ</h2>
    <p>Sử dụng tài khoản nội bộ phòng khám để truy cập hồ sơ Dashboard quản lý.</p>
    
    <div class="alert success" style="font-weight: normal; font-size: 13px; padding: 10px;">
        🔑 <strong>Tài khoản Demo:</strong> bacsi@phongkham.com / phongkham2026
    </div>

    <form method="post" action="/login" class="card">
        <div class="form-group">
            <label>Địa chỉ Email Bác sĩ</label>
            <input type="text" name="email" value="<?= h($old['email'] ?? '') ?>" placeholder="bacsi@phongkham.com">
            <?php if (!empty($errors['email'])): ?>
                <div class="error-text"><?= h($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Mật khẩu đăng nhập</label>
            <input type="password" name="password" placeholder="••••••••">
            <?php if (!empty($errors['password'])): ?>
                <div class="error-text"><?= h($errors['password']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group" style="display:flex; gap:8px; align-items:center;">
            <input type="checkbox" name="remember_me" style="width:auto; margin:0;">
            <label style="margin:0; font-weight:normal; font-size:14px;">Ghi nhớ tài khoản trên thiết bị</label>
        </div>

        <button class="btn primary" type="submit" style="width:100%;">Đăng nhập vào hệ thống</button>
    </form>
</div>