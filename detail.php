<section class="section container detail-page single-column">
    <div class="content-panel" data-reveal>
        <span class="badge">🚐 Tour nổi bật</span>
        <h1><?= htmlspecialchars($tour['name']) ?></h1>
        <p><?= nl2br(htmlspecialchars($tour['description'])) ?></p>
        <div class="meta-list">
            <span class="meta-item">🗓 <?= htmlspecialchars($tour['schedule']) ?></span>
            <span class="meta-item">⏳ <?= htmlspecialchars($tour['duration_days']) ?> ngày</span>
            <span class="meta-item">💰 <?= number_format($tour['price'], 0, ',', '.') ?>đ</span>
        </div>
        <ul>
            <li>Thiết kế trang đặt tour mới theo phong cách clean, nhiều khoảng trắng và dễ thao tác.</li>
            <li>Form đặt tour được làm nổi rõ để tăng tỷ lệ người dùng bấm đặt.</li>
            <li>Phần hiển thị lịch trình và giá được gom thành các nhãn nhỏ, nhìn hiện đại hơn.</li>
        </ul>
    </div>

    <form class="form-card booking-form" method="POST" action="<?= $baseUrl ?>/index.php?controller=tour&action=book" data-reveal>
        <h2>Đặt tour ngay</h2>
        <p>Điền đầy đủ thông tin để hệ thống lưu lại yêu cầu đặt chỗ của bạn.</p>
        <input type="hidden" name="tour_id" value="<?= $tour['id'] ?>">

        <div class="form-group">
            <label>Ngày khởi hành</label>
            <input type="date" name="travel_date" required>
        </div>

        <div class="form-group">
            <label>Số lượng khách</label>
            <input type="number" name="guests" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label>Ghi chú</label>
            <textarea name="note" rows="5" placeholder="Ví dụ: cần xe đưa đón, ưu tiên phòng gia đình..."></textarea>
        </div>

        <button type="submit" class="btn">Xác nhận đặt tour</button>
    </form>
</section>
