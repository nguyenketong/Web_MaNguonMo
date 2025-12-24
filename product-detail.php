<?php
session_start();

// Kết nối database
$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$is_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? 'Khách';

// Lấy ID sản phẩm
$product_id = intval($_GET['id'] ?? 0);

if ($product_id <= 0) {
    header('Location: index.php');
    exit();
}

// Lấy thông tin sản phẩm
$sql = "SELECT t.*, nt.TenNhomThuoc, nsx.TenNuocSX, th.TenThuongHieu 
        FROM thuoc t 
        LEFT JOIN nhom_thuoc nt ON t.MaNhomThuoc = nt.MaNhomThuoc
        LEFT JOIN nuoc_san_xuat nsx ON t.MaNuocSX = nsx.MaNuocSX
        LEFT JOIN thuong_hieu th ON t.MaThuongHieu = th.MaThuongHieu
        WHERE t.MaThuoc = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: index.php');
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

// Lấy thành phần
$thanh_phan = [];
$sql_tp = "SELECT tp.TenThanhPhan, ctp.HamLuong, ctp.Note 
           FROM ct_thanh_phan ctp 
           JOIN thanh_phan tp ON ctp.MaThanhPhan = tp.MaThanhPhan 
           WHERE ctp.MaThuoc = ?";
$stmt_tp = $conn->prepare($sql_tp);
$stmt_tp->bind_param("i", $product_id);
$stmt_tp->execute();
$result_tp = $stmt_tp->get_result();
while ($row = $result_tp->fetch_assoc()) {
    $thanh_phan[] = $row;
}
$stmt_tp->close();

// Lấy tác dụng phụ
// Lấy tác dụng phụ
$tac_dung_phu = [];
$sql_tdp = "SELECT tdp.TenTacDungPhu, tdp.MoTa 
            FROM ct_tac_dung_phu ctdp 
            JOIN tac_dung_phu tdp ON ctdp.MaTacDungPhu = tdp.MaTacDungPhu 
            WHERE ctdp.MaThuoc = ?";
$stmt_tdp = $conn->prepare($sql_tdp);
if ($stmt_tdp) {
    $stmt_tdp->bind_param("i", $product_id);
    $stmt_tdp->execute();
    $result_tdp = $stmt_tdp->get_result();
    while ($row = $result_tdp->fetch_assoc()) {
        $tac_dung_phu[] = $row;
    }
    $stmt_tdp->close();
}

// Lấy đối tượng sử dụng
$doi_tuong = [];
$sql_dt = "SELECT dt.TenDoiTuong, dt.MoTa 
           FROM ct_doi_tuong ctdt 
           JOIN doi_tuong_su_dung dt ON ctdt.MaDoiTuong = dt.MaDoiTuong 
           WHERE ctdt.MaThuoc = ?";
$stmt_dt = $conn->prepare($sql_dt);
$stmt_dt->bind_param("i", $product_id);
$stmt_dt->execute();
$result_dt = $stmt_dt->get_result();
while ($row = $result_dt->fetch_assoc()) {
    $doi_tuong[] = $row;
}
$stmt_dt->close();

// Lấy sản phẩm liên quan
$related = [];
$sql_related = "SELECT MaThuoc, TenThuoc, GiaBan, HinhAnh FROM thuoc 
                WHERE MaNhomThuoc = ? AND MaThuoc != ? LIMIT 4";
$stmt_related = $conn->prepare($sql_related);
$stmt_related->bind_param("ii", $product['MaNhomThuoc'], $product_id);
$stmt_related->execute();
$result_related = $stmt_related->get_result();
while ($row = $result_related->fetch_assoc()) {
    $related[] = $row;
}
$stmt_related->close();

$site_name = "Long Hoàn";
$hotline = "0123.456.7890";
$email = "longhoan@gmail.com";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['TenThuoc']); ?> - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .product-detail-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .breadcrumb { margin-bottom: 20px; color: #666; font-size: 14px; }
        .breadcrumb a { color: #1e5631; text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        
        .product-main { display: grid; grid-template-columns: 450px 1fr; gap: 40px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
        .product-image { text-align: center; }
        .product-image img { max-width: 100%; height: 400px; object-fit: contain; border-radius: 10px; border: 1px solid #eee; }
        
        .product-info h1 { color: #333; font-size: 28px; margin-bottom: 15px; line-height: 1.3; }
        .product-meta { display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap; }
        .meta-item { background: #f5f5f5; padding: 8px 15px; border-radius: 20px; font-size: 13px; }
        .meta-item i { color: #1e5631; margin-right: 5px; }
        
        .product-price { font-size: 32px; color: #1e5631; font-weight: bold; margin: 20px 0; }
        .product-price small { font-size: 16px; color: #999; font-weight: normal; }
        
        .quantity-selector { display: flex; align-items: center; gap: 15px; margin: 25px 0; }
        .quantity-selector label { font-weight: 600; }
        .qty-control { display: flex; align-items: center; border: 2px solid #ddd; border-radius: 8px; overflow: hidden; }
        .qty-control button { width: 45px; height: 45px; border: none; background: #f5f5f5; cursor: pointer; font-size: 20px; font-weight: bold; }
        .qty-control button:hover { background: #1e5631; color: white; }
        .qty-control input { width: 60px; height: 45px; text-align: center; border: none; font-size: 18px; font-weight: bold; }
        
        .action-buttons { display: flex; gap: 15px; margin-top: 25px; }
        .btn-add-cart { flex: 1; padding: 15px 30px; background: #1e5631; color: white; border: none; border-radius: 10px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-add-cart:hover { background: #143d22; transform: translateY(-2px); }
        .btn-buy-now { flex: 1; padding: 15px 30px; background: #ff6b35; color: white; border: none; border-radius: 10px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-buy-now:hover { background: #e55a2b; transform: translateY(-2px); }
        
        .product-tabs { margin-top: 40px; background: white; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); overflow: hidden; }
        .tabs-header { display: flex; background: #f8f9fa; border-bottom: 2px solid #eee; }
        .tab-btn { padding: 18px 30px; border: none; background: none; cursor: pointer; font-size: 16px; font-weight: 600; color: #666; transition: 0.3s; position: relative; }
        .tab-btn.active { color: #1e5631; background: white; }
        .tab-btn.active::after { content: ''; position: absolute; bottom: -2px; left: 0; right: 0; height: 3px; background: #1e5631; }
        .tab-content { padding: 30px; display: none; }
        .tab-content.active { display: block; }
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
                <input type="text" placeholder="Tìm sản phẩm...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
            <div class="header-actions">
                <?php if ($is_logged_in): ?>
                    <div class="action-item">
                        <i class="fas fa-user-circle"></i>
                        <div><small>Xin chào</small><strong><?php echo htmlspecialchars($user_name); ?></strong></div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="action-item" style="text-decoration: none; color: inherit;">
                        <i class="fas fa-user"></i>
                        <div><small>Tài khoản</small><strong>Đăng nhập</strong></div>
                    </a>
                <?php endif; ?>
                <a href="cart.php" class="action-item" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-shopping-cart"></i>
                    <div><small>Giỏ hàng</small><strong id="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?> SP</strong></div>
                </a>
            </div>
        </div>
    </header>

    <!-- Product Detail -->
    <div class="product-detail-container">
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Trang chủ</a> / 
            <a href="#"><?php echo htmlspecialchars($product['TenNhomThuoc'] ?? 'Thuốc'); ?></a> / 
            <span><?php echo htmlspecialchars($product['TenThuoc']); ?></span>
        </div>

        <div class="product-main">
            <div class="product-image">
                <img src="<?php echo $product['HinhAnh'] ?: 'https://via.placeholder.com/400x400/f5f5f5/333?text=' . urlencode($product['TenThuoc']); ?>" 
                     alt="<?php echo htmlspecialchars($product['TenThuoc']); ?>">
            </div>
            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['TenThuoc']); ?></h1>
                
                <div class="product-meta">
                    <?php if ($product['TenNhomThuoc']): ?>
                        <span class="meta-item"><i class="fas fa-pills"></i> <?php echo htmlspecialchars($product['TenNhomThuoc']); ?></span>
                    <?php endif; ?>
                    <?php if ($product['TenThuongHieu']): ?>
                        <span class="meta-item"><i class="fas fa-building"></i> <?php echo htmlspecialchars($product['TenThuongHieu']); ?></span>
                    <?php endif; ?>
                    <?php if ($product['TenNuocSX']): ?>
                        <span class="meta-item"><i class="fas fa-globe"></i> <?php echo htmlspecialchars($product['TenNuocSX']); ?></span>
                    <?php endif; ?>
                    <?php if ($product['DonViTinh']): ?>
                        <span class="meta-item"><i class="fas fa-box"></i> <?php echo htmlspecialchars($product['DonViTinh']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-price">
                    <?php echo number_format($product['GiaBan'], 0, ',', '.'); ?>đ
                    <small>/ <?php echo $product['DonViTinh'] ?: 'Hộp'; ?></small>
                </div>

                <div class="quantity-selector">
                    <label>Số lượng:</label>
                    <div class="qty-control">
                        <button type="button" onclick="changeQty(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="99">
                        <button type="button" onclick="changeQty(1)">+</button>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn-add-cart" onclick="addToCart(<?php echo $product_id; ?>)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                    <button class="btn-buy-now" onclick="buyNow(<?php echo $product_id; ?>)">
                        <i class="fas fa-bolt"></i> Mua ngay
                    </button>
                </div>

                <div style="margin-top: 25px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                        <div><i class="fas fa-truck" style="color: #1e5631;"></i> Giao hàng toàn quốc</div>
                        <div><i class="fas fa-shield-alt" style="color: #1e5631;"></i> Cam kết chính hãng</div>
                        <div><i class="fas fa-undo" style="color: #1e5631;"></i> Đổi trả trong 7 ngày</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="product-tabs">
            <div class="tabs-header">
                <button class="tab-btn active" onclick="showTab('description')">Mô tả sản phẩm</button>
                <button class="tab-btn" onclick="showTab('ingredients')">Thành phần</button>
                <button class="tab-btn" onclick="showTab('side-effects')">Tác dụng phụ</button>
                <button class="tab-btn" onclick="showTab('target')">Đối tượng sử dụng</button>
            </div>

            <div id="description" class="tab-content active">
                <h3 style="color: #1e5631; margin-bottom: 15px;"><i class="fas fa-info-circle"></i> Mô tả sản phẩm</h3>
                <?php if ($product['MoTa']): ?>
                    <p style="line-height: 1.8; color: #555;"><?php echo nl2br(htmlspecialchars($product['MoTa'])); ?></p>
                <?php else: ?>
                    <p style="color: #999; font-style: italic;">Chưa có mô tả cho sản phẩm này.</p>
                <?php endif; ?>
            </div>

            <div id="ingredients" class="tab-content">
                <h3 style="color: #1e5631; margin-bottom: 15px;"><i class="fas fa-flask"></i> Thành phần</h3>
                <?php if (!empty($thanh_phan)): ?>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f5f5f5;">
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #1e5631;">Thành phần</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #1e5631;">Hàm lượng</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #1e5631;">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($thanh_phan as $tp): ?>
                                <tr>
                                    <td style="padding: 12px; border-bottom: 1px solid #eee;"><strong><?php echo htmlspecialchars($tp['TenThanhPhan']); ?></strong></td>
                                    <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($tp['HamLuong'] ?: '-'); ?></td>
                                    <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($tp['Note'] ?: '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #999; font-style: italic;">Chưa có thông tin thành phần.</p>
                <?php endif; ?>
            </div>

            <div id="side-effects" class="tab-content">
                <h3 style="color: #1e5631; margin-bottom: 15px;"><i class="fas fa-exclamation-triangle"></i> Tác dụng phụ</h3>
                <?php if (!empty($tac_dung_phu)): ?>
                    <div style="display: grid; gap: 15px;">
                        <?php foreach ($tac_dung_phu as $tdp): ?>
                            <div style="padding: 15px; background: #fff3e0; border-left: 4px solid #ff9800; border-radius: 5px;">
                                <strong style="color: #e65100;"><?php echo htmlspecialchars($tdp['TenTacDungPhu']); ?></strong>
                                <?php if (!empty($tdp['MoTa'])): ?>
                                    <p style="margin-top: 8px; color: #666; font-size: 14px;"><?php echo htmlspecialchars($tdp['MoTa']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #999; font-style: italic;">Chưa có thông tin tác dụng phụ.</p>
                <?php endif; ?>
            </div>

            <div id="target" class="tab-content">
                <h3 style="color: #1e5631; margin-bottom: 15px;"><i class="fas fa-users"></i> Đối tượng sử dụng</h3>
                <?php if (!empty($doi_tuong)): ?>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                        <?php foreach ($doi_tuong as $dt): ?>
                            <div style="padding: 15px 25px; background: #e8f5e9; border-radius: 10px; text-align: center;">
                                <i class="fas fa-user-check" style="font-size: 24px; color: #1e5631; display: block; margin-bottom: 8px;"></i>
                                <strong style="color: #1e5631;"><?php echo htmlspecialchars($dt['TenDoiTuong']); ?></strong>
                                <?php if ($dt['MoTa']): ?>
                                    <p style="margin-top: 5px; font-size: 12px; color: #666;"><?php echo htmlspecialchars($dt['MoTa']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #999; font-style: italic;">Chưa có thông tin đối tượng sử dụng.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related)): ?>
        <div style="margin-top: 40px;">
            <h2 style="color: #1e5631; margin-bottom: 20px;"><i class="fas fa-th-large"></i> Sản phẩm liên quan</h2>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                <?php foreach ($related as $item): ?>
                    <a href="product-detail.php?id=<?php echo $item['MaThuoc']; ?>" style="text-decoration: none; color: inherit;">
                        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s;">
                            <img src="<?php echo $item['HinhAnh'] ?: 'https://via.placeholder.com/200'; ?>" 
                                 style="width: 100%; height: 150px; object-fit: contain; margin-bottom: 15px;">
                            <h4 style="font-size: 14px; margin-bottom: 10px; height: 40px; overflow: hidden;"><?php echo htmlspecialchars($item['TenThuoc']); ?></h4>
                            <p style="color: #1e5631; font-weight: bold;"><?php echo number_format($item['GiaBan'], 0, ',', '.'); ?>đ</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 50px;">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. Bản quyền thuộc về <?php echo $site_name; ?>.</p>
            </div>
        </div>
    </footer>

    <script>
        function changeQty(change) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value) + change;
            if (value < 1) value = 1;
            if (value > 99) value = 99;
            input.value = value;
        }

        function addToCart(productId) {
            const quantity = parseInt(document.getElementById('quantity').value);
            
            // Thêm từng sản phẩm theo số lượng
            let promises = [];
            for (let i = 0; i < quantity; i++) {
                promises.push(
                    fetch('cart-handler.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: `action=add&product_id=${productId}`
                    })
                );
            }
            
            Promise.all(promises).then(() => {
                fetch('cart-handler.php?action=get_count')
                    .then(r => r.json())
                    .then(data => {
                        document.getElementById('cart-count').textContent = data.cart_count + ' SP';
                        showNotification('Đã thêm ' + quantity + ' sản phẩm vào giỏ hàng!');
                    });
            });
        }

        function buyNow(productId) {
            addToCart(productId);
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 500);
        }

        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            event.target.classList.add('active');
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed; top: 20px; right: 20px; background: #1e5631; color: white;
                padding: 15px 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                z-index: 10000; animation: slideIn 0.3s ease;
            `;
            notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
