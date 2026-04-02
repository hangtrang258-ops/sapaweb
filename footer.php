</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3>Sa Pa Travel Explorer</h3>
            <p>Website du lịch theo mô hình MVC, tập trung vào trải nghiệm khám phá Sa Pa hiện đại, trực quan và thân thiện.</p>
        </div>
        <div>
            <h4>Khám phá</h4>
            <ul>
                <li><a href="<?= $baseUrl ?>/index.php?controller=location&action=index">Địa điểm nổi bật</a></li>
                <li><a href="<?= $baseUrl ?>/index.php?controller=tour&action=index">Tour hấp dẫn</a></li>
                <li><a href="<?= $baseUrl ?>/index.php?controller=hotel&action=index">Khách sạn đẹp</a></li>
            </ul>
        </div>
        <div>
            <h4>Kết nối</h4>
            <ul>
                <li><a href="<?= $baseUrl ?>/index.php?controller=blog&action=index">Blog & Review</a></li>
                <li><a href="<?= $baseUrl ?>/index.php?controller=auth&action=register">Tạo tài khoản</a></li>
                <li><a href="<?= $baseUrl ?>/index.php?controller=auth&action=login">Đăng nhập</a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© 2026 Sa Pa Travel Explorer — Chạm mây, chạm cảm xúc.</p>
    </div>
</footer>

<button class="back-to-top" type="button" aria-label="Lên đầu trang" data-back-to-top>↑</button>
<script src="<?= $baseUrl ?>/assets/js/main.js"></script>
</body>
</html>
