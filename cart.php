<?php
session_start();

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Kết nối database
$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? 'Khách';

// Tính tổng giỏ hàng
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_str = implode(',', array_map('intval', $ids));
    
    $sql = "SELECT MaThuoc, TenThuoc, GiaBan, HinhAnh, DonViTinh FROM thuoc WHERE MaThuoc IN ($ids_str)";
    $result = $conn->query($sql);
    
    while ($row = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$row['MaThuoc']];
        $subtotal = $row['GiaBan'] * $quantity;
        $total += $subtotal;
        
        $cart_items[] = [
            'id' => $row['MaThuoc'],
            'name' => $row['TenThuoc'],
            'price' => $row['GiaBan'],
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'image' => $row['HinhAnh'],
            'unit' => $row['DonViTinh']
        ];
    }
}

$site_name = "Long Hoàn";
$hotline = "0123.456.7890";
$email = "longhoan@gmail.com";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #1e5631;
        }
        
        .cart-header h1 {
            color: #1e5631;
            font-size: 32px;
        }
        
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        
        .cart-items {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr 120px 120px 120px 50px;
            gap: 20px;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-image img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .cart-item-name {
            font-weight: 600;
            color: #333;
        }
        
        .cart-item-price {
            color: #1e5631;
            font-weight: bold;
            font-size: 16px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
        }
        
        .quantity-control button {
            width: 30px;
            height: 30px;
            border: none;
            background: #f5f5f5;
            cursor: pointer;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .quantity-control button:hover {
            background: #1e5631;
            color: white;
        }
        
        .quantity-control input {
            width: 50px;
            text-align: center;
            border: none;
            font-weight: bold;
        }
        
        .cart-item-subtotal {
            font-weight: bold;
            color: #1e5631;
            font-size: 18px;
        }
        
        .remove-item {
            background: #f44336;
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .remove-item:hover {
            background: #d32f2f;
            transform: scale(1.1);
        }
        
        .cart-summary {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .cart-summary h2 {
            color: #1e5631;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #1e5631;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .summary-row.total {
            font-size: 20px;
            font-weight: bold;
            color: #1e5631;
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid #1e5631;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: #1e5631;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }
        
        .checkout-btn:hover {
            background: #143d22;
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .empty-cart i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-cart h2 {
            color: #666;
            margin-bottom: 10px;
        }
        
        .continue-shopping {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #1e5631;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        
        .continue-shopping:hover {
            background: #143d22;
        }
    </style>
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
                <a href="index.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-plus-circle"></i>
                    <h1><?php echo $site_name; ?></h1>
                </a>
            </div>
            
            <div class="header-actions">
                <?php if ($is_logged_in): ?>
                    <div class="action-item">
                        <i class="fas fa-user-circle"></i>
                        <div>
                            <small>Xin chào</small>
                            <strong><?php echo htmlspecialchars($user_name); ?></strong>
                        </div>
                    </div>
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
                        <strong><?php echo count($_SESSION['cart']); ?> sản phẩm</strong>
                    </div>
                </a>
            </div>
        </div>
    </header>

    <!-- Cart Content -->
    <div class="cart-container">
        <div class="cart-header">
            <h1><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h1>
            <a href="index.php" class="continue-shopping">
                <i class="fas fa-arrow-left"></i> Tiếp tục mua hàng
            </a>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Giỏ hàng trống</h2>
                <p>Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                <a href="index.php" class="continue-shopping">Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item" data-id="<?php echo $item['id']; ?>">
                            <div class="cart-item-image">
                                <img src="<?php echo $item['image'] ?: 'https://via.placeholder.com/100'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>
                            <div class="cart-item-info">
                                <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <small style="color: #666;">Đơn vị: <?php echo $item['unit'] ?: 'Hộp'; ?></small>
                            </div>
                            <div class="cart-item-price">
                                <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                            </div>
                            <div class="quantity-control">
                                <button onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" readonly>
                                <button onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                            </div>
                            <div class="cart-item-subtotal">
                                <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>đ
                            </div>
                            <button class="remove-item" onclick="removeItem(<?php echo $item['id']; ?>)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h2>Tổng đơn hàng</h2>
                    <div class="summary-row">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="summary-row">
                        <span>Phí vận chuyển:</span>
                        <span><?php echo $total >= 500000 ? 'Miễn phí' : '30.000đ'; ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span><?php echo number_format($total >= 500000 ? $total : $total + 30000, 0, ',', '.'); ?>đ</span>
                    </div>
                    <button class="checkout-btn" onclick="checkout()">
                        <i class="fas fa-credit-card"></i> Thanh toán
                    </button>
                    <a href="index.php" class="continue-shopping" style="display: block; text-align: center; margin-top: 15px;">
                        <i class="fas fa-arrow-left"></i> Tiếp tục mua hàng
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function updateQuantity(productId, change) {
            fetch('cart-handler.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=update&product_id=${productId}&change=${change}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function removeItem(productId) {
            if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                fetch('cart-handler.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `action=remove&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }

        function checkout() {
            <?php if (!$is_logged_in): ?>
                alert('Vui lòng đăng nhập để thanh toán!');
                window.location.href = 'login.php';
            <?php else: ?>
                alert('Chức năng thanh toán đang được phát triển!');
            <?php endif; ?>
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
