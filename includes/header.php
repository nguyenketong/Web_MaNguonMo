<?php
// Header component cho trang người dùng
// Cần gọi session_start() trước khi include file này

$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? 'Khách';
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$site_name = "Long Hoàn";
$hotline = "0123.456.7890";
$email = "longhoan@gmail.com";

// Menu items
$menu_items = [
    ['name' => 'Trang chủ', 'url' => 'index.php'],
    ['name' => 'Thuốc', 'url' => '#'],
    ['name' => 'Thực phẩm chức năng', 'url' => '#'],
    ['name' => 'Dược mỹ phẩm', 'url' => '#'],
    ['name' => 'Liên hệ', 'url' => '#']
];
?>

<!-- Header Top -->
<div class="header-top">
    <div class="container">
        <div class="header-top-left">
            <span><i class="fas fa-envelope"></i> <?php echo $email; ?></span>
            <span><i class="fas fa-phone"></i> <?php echo $hotline; ?></span>
        </div>
        <div class="header-top-right">
            <span>MIỄN PHÍ VẬN CHUYỂN CHO ĐƠN HÀNG TRÊN 500.000đ</span>
        </div>
    </div>
</div>

<!-- Header Main -->
<header class="header-main">
    <div class="container">
        <div class="logo">
            <a href="index.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-plus-circle"></i>
                <h1><?php echo $site_name; ?></h1>
            </a>
        </div>
        
        <div class="search-bar">
            <form action="search.php" method="GET">
                <input type="text" name="q" placeholder="Tìm sản phẩm, dược mỹ phẩm...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        
        <div class="header-actions">
            <div class="action-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <small>Tìm</small>
                    <strong>Nhà thuốc</strong>
                </div>
            </div>

            <?php if ($is_logged_in): ?>
                <a href="profile.php" class="action-item" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-user-circle"></i>
                    <div>
                        <small>Xin chào</small>
                        <strong><?php echo htmlspecialchars($user_name); ?></strong>
                    </div>
                </a>
                <a href="logout.php" class="action-item" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-sign-out-alt"></i>
                    <div>
                        <small>Tài khoản</small>
                        <strong>Đăng xuất</strong>
                    </div>
                </a>
            <?php else: ?>
                <a href="login.php" class="action-item" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-user"></i>
                    <div>
                        <small>Tài khoản</small>
                        <strong>Đăng nhập</strong>
                    </div>
                </a>
            <?php endif; ?>
            
            <a href="cart.php" class="action-item" style="text-decoration: none; color: inherit;">
                <i class="fas fa-shopping-cart"></i>
                <div>
                    <small>Giỏ hàng</small>
                    <strong id="cart-count"><?php echo $cart_count; ?> sản phẩm</strong>
                </div>
            </a>
        </div>
    </div>
</header>

<!-- Navigation -->
<nav class="main-nav">
    <div class="container">
        <ul class="nav-menu">
            <?php foreach ($menu_items as $item): ?>
                <li><a href="<?php echo $item['url']; ?>"><?php echo $item['name']; ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="hotline">
            <i class="fas fa-phone-alt"></i> <?php echo $hotline; ?>
        </div>
    </div>
</nav>
