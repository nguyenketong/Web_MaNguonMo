<?php
// Footer component cho trang người dùng
$site_name = $site_name ?? "Long Hoàn";
$hotline = $hotline ?? "0123.456.7890";
$email = $email ?? "longhoan@gmail.com";
?>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <p>Bạn cần tư vấn về thuốc và chăm sóc sức khỏe? Đừng ngần ngại!</p>
            <p class="cta-subtitle">Chúng tôi luôn hỗ trợ bạn 24/7 với đội ngũ dược sĩ chuyên nghiệp</p>
        </div>
        <div class="cta-buttons">
            <a class="cta-btn cta-phone" href="tel:<?php echo str_replace('.', '', $hotline); ?>">
                <i class="fas fa-phone"></i> <?php echo $hotline; ?>
            </a>
            <a class="cta-btn cta-messenger" href="#">
                <i class="fab fa-facebook-messenger"></i> Chat Messenger
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h3>Về <?php echo $site_name; ?></h3>
                <ul>
                    <li><a href="#">Giới thiệu</a></li>
                    <li><a href="#">Hệ thống cửa hàng</a></li>
                    <li><a href="#">Giấy phép kinh doanh</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Dịch vụ khách hàng</h3>
                <ul>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Chính sách giao hàng</a></li>
                    <li><a href="#">Hướng dẫn mua hàng</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Liên hệ</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> <?php echo $hotline; ?></li>
                    <li><i class="fas fa-envelope"></i> <?php echo $email; ?></li>
                    <li><i class="fas fa-map-marker-alt"></i> Địa chỉ cửa hàng</li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Theo dõi chúng tôi</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. Bản quyền thuộc về <?php echo $site_name; ?>.</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
