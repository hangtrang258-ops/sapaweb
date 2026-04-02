<section class="section container auth-layout">
    <div class="content-panel" data-reveal>
        <span class="badge">✨ Tạo tài khoản mới</span>
        <h1>Đăng ký để bắt đầu sử dụng website du lịch Sa Pa</h1>
        <p>Trang đăng ký đã được chỉnh lại để đồng bộ thiết kế với toàn bộ website, sử dụng CSS hiện đại, bo góc mềm, màu sắc dễ nhìn và hiệu ứng focus đẹp hơn.</p>
        <ul>
            <li>Giao diện rõ ràng, dễ nhập thông tin.</li>
            <li>Thiết kế responsive cho cả điện thoại và máy tính.</li>
            <li>Dễ mở rộng thêm avatar, thông tin cá nhân, lịch sử đặt tour.</li>
        </ul>
    </div>

    <form class="form-card" method="POST" action="<?= $baseUrl ?>/index.php?controller=auth&action=doRegister" data-reveal>
        <h2>Đăng ký tài khoản</h2>
        <p>Tạo tài khoản nhanh chỉ trong vài bước.</p>

        <div class="form-grid">
            <div class="form-group full">
                <label>Họ và tên</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group full">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
                <span class="field-hint">Nên dùng ít nhất 6 ký tự.</span>
            </div>
            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" required>
            </div>
        </div>

        <button type="submit" class="btn">Đăng ký</button>
    </form>
</section>
