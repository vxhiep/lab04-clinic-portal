<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
    <h2>Sổ lịch hẹn Đăng ký Khám bệnh</h2>
    <a class="btn primary" href="/appointments/create">+ Đặt lịch khám mới</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Mã lịch</th>
            <th>Tên Bệnh nhân</th>
            <th>Chuyên khoa</th>
            <th>Email liên hệ</th>
            <th>Số điện thoại</th>
            <th>Thời điểm đăng ký</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($items)): ?>
            <tr>
                <td colspan="6" style="text-align: center; color: #64748b;">Chưa có lịch hẹn bệnh nhân nào được ghi nhận.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td style="font-weight: 700; color: #0369a1;"><?= h($item['id']) ?></td>
                    <td style="font-weight: 600;"><?= h($item['patient_name']) ?></td>
                    <td>
                        <?php
                            switch($item['specialty']) {
                                case 'pediatrics': echo 'Nhi khoa'; break;
                                case 'cardiology': echo 'Tim mạch học'; break;
                                case 'dermatology': echo 'Da liễu'; break;
                                case 'internal_medicine': echo 'Nội tổng quát'; break;
                                default: echo h($item['specialty']);
                            }
                        ?>
                    </td>
                    <td><?= h($item['email']) ?></td>
                    <td><?= h($item['phone']) ?></td>
                    <td style="font-size: 13px; color: #64748b;"><?= h($item['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>