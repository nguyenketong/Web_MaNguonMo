<?php
session_start();

// Kiểm tra đăng nhập
$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? 'Khách';

// Cấu hình trang
$page_title = "Long Hoàn - Cửa hàng thuốc tây";
$site_name = "Long Hoàn";
$hotline = "0123.456.7890";
$email = "longhoan@gmail.com";

// Danh sách danh mục
$categories = [
    ['icon' => 'fa-pills', 'name' => 'Thuốc theo đơn', 'has_submenu' => false],
    ['icon' => 'fa-capsules', 'name' => 'Hạ sốt giảm đau', 'has_submenu' => false],
    ['icon' => 'fa-heartbeat', 'name' => 'Chăm sóc sức khỏe', 'has_submenu' => true],
    ['icon' => 'fa-baby', 'name' => 'Dược mỹ phẩm', 'has_submenu' => true],
    ['icon' => 'fa-leaf', 'name' => 'Thực tế y tế', 'has_submenu' => true],
    ['icon' => 'fa-apple-alt', 'name' => 'Thực phẩm chức năng', 'has_submenu' => true],
    ['icon' => 'fa-spray-can', 'name' => 'Vitamin', 'has_submenu' => false],
    ['icon' => 'fa-child', 'name' => 'Thần ngoại ty khác', 'has_submenu' => false],
    ['icon' => 'fa-medkit', 'name' => 'Thuốc', 'has_submenu' => false],
];

// Danh sách menu
$menu_items = [
    'Trang chủ',
    'Thuốc',
    'Thực phẩm chức năng',
    'Dược mỹ phẩm',
    'Chăm sóc cá nhân',
    'Thiết bị y tế',
    'Sản phẩm',
    'Bán chạy nhất',
    'Liên hệ'
];

// Kết nối database và lấy sản phẩm
$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$products = [];
if ($conn->connect_error) {
    // Nếu không kết nối được database, dùng dữ liệu mẫu
    $products = [
        [
            'id' => 1,
            'name' => 'Sản phẩm mẫu',
            'price' => '0',
            'rating' => 5,
            'image' => 'https://via.placeholder.com/200x200/f5f5f5/333?text=No+Database',
            'description' => 'Không thể kết nối database'
        ]
    ];
} else {
    // Lấy sản phẩm từ database
    $sql = "SELECT t.MaThuoc as id, t.TenThuoc as name, t.GiaBan as price, 
            t.MoTa as description, t.HinhAnh as image, nt.TenNhomThuoc as category
            FROM thuoc t 
            LEFT JOIN nhom_thuoc nt ON t.MaNhomThuoc = nt.MaNhomThuoc 
            ORDER BY t.MaThuoc DESC 
            LIMIT 12";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => number_format($row['price'], 0, ',', '.') . 'đ',
                'rating' => 5,
                'image' => !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/200x200/f5f5f5/333?text=' . urlencode($row['name']),
                'description' => !empty($row['description']) ? substr($row['description'], 0, 150) . '...' : 'Chưa có mô tả',
                'category' => $row['category'] ?? 'Chưa phân loại'
            ];
        }
    }
    
    // Nếu không có sản phẩm trong database, hiển thị thông báo
    if (empty($products)) {
        $products = [
            [
                'id' => 0,
                'name' => 'Chưa có sản phẩm',
                'price' => '0đ',
                'rating' => 0,
                'image' => 'https://via.placeholder.com/200x200/f5f5f5/333?text=No+Products',
                'description' => 'Vui lòng thêm sản phẩm từ trang quản trị',
                'category' => ''
            ]
        ];
    }
}

// Danh sách bài viết
$articles = [
    [
        'id' => 1,
        'title' => 'Làm thế nào để quản lý căng thẳng và lo âu?',
        'excerpt' => 'Căng thẳng và lo âu là những vấn đề phổ biến trong cuộc sống hiện đại. Hãy cùng tìm hiểu các phương pháp giúp bạn quản lý tốt hơn...',
        'date' => '25 Th11',
        'image' => 'https://via.placeholder.com/350x250/e8f5e9/333?text=Article+1'
    ],
    [
        'id' => 2,
        'title' => 'Làm thế nào để quản lý căng thẳng và lo âu?',
        'excerpt' => 'Căng thẳng và lo âu là những vấn đề phổ biến trong cuộc sống hiện đại. Hãy cùng tìm hiểu các phương pháp giúp bạn quản lý tốt hơn...',
        'date' => '23 Th11',
        'image' => 'https://via.placeholder.com/350x250/fff3e0/333?text=Article+2'
    ],
    [
        'id' => 3,
        'title' => 'Bổ khỏe tiêu hóa, cùng mẹ khám phá Disney Land Nhật Bản',
        'excerpt' => 'Chăm sóc sức khỏe tiêu hóa cho bé là điều quan trọng. Cùng khám phá những mẹo hay và trải nghiệm thú vị tại Disney Land...',
        'date' => '20 Th11',
        'image' => 'https://via.placeholder.com/350x250/e3f2fd/333?text=Article+3'
    ],
];

// Tabs sản phẩm
$product_tabs = ['Tất cả', 'Quà tặng', 'Phổ biến', 'Đề xuất', 'Sản phẩm mới'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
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
                <i class="fas fa-plus-circle"></i>
                <h1><?php echo $site_name; ?></h1>
            </div>
            
            <div class="search-bar">
                <input type="text" placeholder="Tìm sản phẩm, dược mỹ phẩm...">
                <button type="submit"><i class="fas fa-search"></i></button>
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
                            <strong>Đăng nhập/Đăng ký</strong>
                        </div>
                    </a>
                <?php endif; ?>
                <div class="action-item">
                    <i class="fas fa-file-alt"></i>
                    <div>
                        <small>Yêu thích</small>
                        <strong>Danh sách yêu thích</strong>
                    </div>
                </div>
                <a href="cart.php" class="action-item" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-shopping-cart"></i>
                    <div>
                        <small>Giỏ hàng</small>
                        <strong id="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?> sản phẩm</strong>
                    </div>
                </a>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-menu">
                <?php foreach ($menu_items as $menu_item): ?>
                    <li><a><?php echo $menu_item; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <div class="hotline">
                <i class="fas fa-phone-alt"></i> <?php echo $hotline; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-main">
                <img src="https://via.placeholder.com/800x400/e8f5e9/333?text=How+to+manage+stress+and+anxiety" alt="Hero Banner">
                <div class="hero-text">
                    <h2>Làm thế nào để quản lý căng thẳng và lo âu?</h2>
                </div>
            </div>
            <div class="hero-sidebar">
                <div class="sidebar-banner">
                    <img src="https://via.placeholder.com/300x180/fff3e0/333?text=Eucerin+Daily+Routine" alt="Eucerin">
                </div>
                <div class="sidebar-banner">
                    <img src="https://via.placeholder.com/300x180/e8f5e9/333?text=VICHY+Dermatological+Beauty" alt="Vichy">
                </div>
            </div>
        </div>
    </section>

    <!-- Product Tabs -->
    <section class="product-section">
        <div class="container">
            <div class="product-tabs">
                <?php foreach ($product_tabs as $index => $tab): ?>
                    <button class="tab-btn <?php echo $index === 0 ? 'active' : ''; ?>">
                        <?php echo $tab; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="product-layout">
                <!-- Sidebar Categories -->
                <aside class="sidebar-categories">
                    <h3>Danh mục sản phẩm</h3>
                    <p class="category-desc">Khám phá các danh mục sản phẩm đa dạng của chúng tôi</p>
                    
                    <ul class="category-list">
                        <?php foreach ($categories as $category): ?>
                            <li>
                                <a>
                                    <span>
                                        <i class="fas <?php echo $category['icon']; ?>"></i>
                                        <?php echo $category['name']; ?>
                                    </span>
                                    <?php if ($category['has_submenu']): ?>
                                        <i class="fas fa-chevron-right"></i>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="sidebar-banner-ad">
                        <img src="https://via.placeholder.com/150x200/e3f2fd/333?text=Eucerin+Banner" alt="Eucerin">
                    </div>
                </aside>

                <!-- Products Main -->
                <div class="products-main">
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>" style="text-decoration: none; color: inherit;">
                                    <div class="product-image">
                                        <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <div class="product-rating">
                                        <?php for ($i = 0; $i < $product['rating']; $i++): ?>
                                            <i class="fas fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="product-price"><?php echo $product['price']; ?></p>
                                </a>
                                <button class="add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Product List View -->
                    <div class="products-list">
                        <?php foreach (array_slice($products, 0, 4) as $product): ?>
                            <div class="product-list-item">
                                <div class="product-list-image">
                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                <div class="product-list-info">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <div class="product-rating">
                                        <?php for ($i = 0; $i < $product['rating']; $i++): ?>
                                            <i class="fas fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="product-price"><?php echo $product['price']; ?></p>
                                    <p class="product-desc"><?php echo $product['description']; ?></p>
                                    <button class="add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles and Tips Section -->
    <section class="articles-section">
        <div class="container">
            <h2 class="section-title">Bài viết và Mẹo hay</h2>
            <p class="section-subtitle">Cập nhật những kiến thức hữu ích về sức khỏe và chăm sóc bản thân</p>
            
            <div class="articles-grid">
                <?php foreach ($articles as $article): ?>
                    <article class="article-card">
                        <div class="article-image">
                            <img src="<?php echo $article['image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                            <span class="article-date">
                                <i class="fas fa-calendar"></i> <?php echo $article['date']; ?>
                            </span>
                        </div>
                        <div class="article-content">
                            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                            <p><?php echo $article['excerpt']; ?></p>
                            <a class="read-more">Đọc thêm <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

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
                <a class="cta-btn cta-messenger">
                    <i class="fab fa-facebook-messenger"></i> Chat Messenger
                </a>
            </div>
        </div>
    </section>

    <!-- Banner Section -->
    <section class="banner-section">
        <div class="container">
            <img src="https://via.placeholder.com/1200x200/e3f2fd/333?text=Stay+Safe+Wear+a+Mask" alt="Safety Banner">
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>Về <?php echo $site_name; ?></h3>
                    <ul>
                        <li><a>Giới thiệu</a></li>
                        <li><a>Hệ thống cửa hàng</a></li>
                        <li><a>Giấy phép kinh doanh</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Dịch vụ khách hàng</h3>
                    <ul>
                        <li><a>Chính sách đổi trả</a></li>
                        <li><a>Chính sách giao hàng</a></li>
                        <li><a>Hướng dẫn mua hàng</a></li>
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
                        <a><i class="fab fa-facebook"></i></a>
                        <a><i class="fab fa-instagram"></i></a>
                        <a><i class="fab fa-youtube"></i></a>
                        <a><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. Bản quyền thuộc về <?php echo $site_name; ?>.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Thêm vào giỏ hàng
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                
                fetch('cart-handler.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `action=add&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Cập nhật số lượng giỏ hàng
                        document.getElementById('cart-count').textContent = data.cart_count + ' sản phẩm';
                        
                        // Hiển thị thông báo
                        alert('✓ Đã thêm vào giỏ hàng!');
                        
                        // Hoặc dùng notification đẹp hơn
                        showNotification('Đã thêm vào giỏ hàng!');
                    } else {
                        alert('Có lỗi xảy ra: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra khi thêm vào giỏ hàng');
                });
            });
        });
        
        // Hiển thị notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #1e5631;
                color: white;
                padding: 15px 25px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                z-index: 10000;
                animation: slideIn 0.3s ease;
            `;
            notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }
        
        // CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(400px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(400px); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
<?php 
if (isset($conn)) {
    $conn->close(); 
}
?>
