<section class="section container auth-layout">
    <div class="content-panel" data-reveal>
        <span class="badge">🔐 Chào mừng quay lại</span>
        <h1>Đăng nhập để tiếp tục hành trình khám phá Sa Pa</h1>
        <p>Form đăng nhập đã được làm lại đẹp hơn với bố cục 2 cột. Bên trái là phần giới thiệu, bên phải là form nổi bật giúp trang nhìn chuyên nghiệp và hiện đại hơn.</p>
        <ul>
            <li>Lưu lịch sử đặt tour.</li>
            <li>Đăng bài chia sẻ trải nghiệm.</li>
            <li>Quản lý tài khoản thuận tiện hơn.</li>
        </ul>
    </div>

    <form class="form-card" method="POST" action="<?= $baseUrl ?>/index.php?controller=auth&action=doLogin" data-reveal>
        <h2>Đăng nhập</h2>
        <p>Điền email và mật khẩu để truy cập hệ thống.</p>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Đăng nhập</button>
        <p>Chưa có tài khoản? <a href="<?= $baseUrl ?>/index.php?controller=auth&action=register">Đăng ký</a></p>
    </form>
</section>
