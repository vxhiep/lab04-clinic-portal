<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hệ thống Quản lý Đặt lịch Phòng khám</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <nav class="navbar">
        <strong>🏥 Clinic Portal</strong>
        <a href="/">Tổng quan</a>
        <a href="/appointments">Sổ lịch hẹn</a>
        <a href="/appointments/create">Đặt lịch khám</a>
        <a href="/dashboard">Bác sĩ Dashboard</a>
        <?php if (isset($_SESSION['doctor_id'])): ?>
            <form method="post" action="/logout" class="inline-form">
                <button type="submit" class="link-button">Đăng xuất (<?= h($_SESSION['doctor_name']) ?>)</button>
            </form>
        <?php else: ?>
            <a href="/login">Đăng nhập bác sĩ</a>
        <?php endif; ?>
    </nav>

    <main class="container">
        <?php if ($success = flash_get('success')): ?>
            <div class="alert success"><?= h($success) ?></div>
        <?php endif; ?>

        <?php if ($error = flash_get('error')): ?>
            <div class="alert error"><?= h($error) ?></div>
        <?php endif; ?>

        <?php require view_path($view); ?>
    </main>
</body>
</html>