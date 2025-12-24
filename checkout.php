<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'] ?? '';

// Lấy thông tin user
$user_info = $conn->query("SELECT * FROM nguoi_dung WHERE MaNguoiDung = $user_id")->fetch_assoc();

// Tính giỏ hàng
$cart_items = [];
$subtotal = 0;

$ids = array_keys($_SESSION['cart']);
$ids_str = implode(',', array_map('intval', $ids));
$result = $conn->query("SELECT MaThuoc, TenThuoc, GiaBan, SoLuongTon FROM thuoc WHERE MaThuoc IN ($ids_str)");

while ($row = $result->fetch_assoc()) {
    $qty = $_SESSION['cart'][$row['MaThuoc']];
    $item_total = $row['GiaBan'] * $qty;
    $subtotal += $item_total;
    $cart_items[] = [
        'id' => $row['MaThuoc'],
        'name' => $row['TenThuoc'],
        'price' => $row['GiaBan'],
        'quantity' => $qty,
        'total' => $item_total,
        'stock' => $row['SoLuongTon']
    ];
}

$shipping = $subtotal >= 500000 ? 0 : 30000;
$total = $subtotal + $shipping;

// Xử lý đặt hàng
$msg = ""; $msg_type = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten = trim($_POST['ho_ten']);
    $sdt = trim($_POST['sdt']);
    $dia_chi = trim($_POST['dia_chi']);
    $phuong_thuc = $_POST['phuong_thuc'];
    $ghi_chu = trim($_POST['ghi_chu']);

    // Kiểm tra tồn kho
    $stock_error = false;
    foreach ($cart_items as $item) {
        if ($item['quantity'] > $item['stock']) {
            $msg = "Sản phẩm '{$item['name']}' chỉ còn {$item['stock']} trong kho!";
            $msg_type = "error";
            $stock_error = true;
            break;
        }
    }
    
    if (!$stock_error) {
        // Tạo đơn hàng
        $stmt = $conn->prepare("INSERT INTO don_hang (MaNguoiDung, NgayDatHang, TongTien, TrangThai, PhuongThucThanhToan, DiaChiGiaoHang) VALUES (?, NOW(), ?, 'Chờ xử lý', ?, ?)");
        $stmt->bind_param("idss", $user_id, $total, $phuong_thuc, $dia_chi);
        $stmt->execute();
        $order_id = $conn->insert_id;
        $stmt->close();
        
        // Thêm chi tiết đơn hàng
        foreach ($cart_items as $item) {
            $stmt = $conn->prepare("INSERT INTO chi_tiet_don_hang (MaDonHang, MaThuoc, SoLuong, DonGia, ThanhTien) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $order_id, $item['id'], $item['quantity'], $item['price'], $item['total']);
            $stmt->execute();
            $stmt->close();
            
            // Trừ tồn kho
            $conn->query("UPDATE thuoc SET SoLuongTon = SoLuongTon - {$item['quantity']} WHERE MaThuoc = {$item['id']}");
        }
        
        // Cập nhật thông tin user
        $stmt = $conn->prepare("UPDATE nguoi_dung SET DiaChi = ?, SoDienThoai = ? WHERE MaNguoiDung = ?");
        $stmt->bind_param("ssi", $dia_chi, $sdt, $user_id);
        $stmt->execute();
        $stmt->close();
        
        // Xóa giỏ hàng
        $_SESSION['cart'] = [];
        
        // Chuyển đến trang thành công
        header("Location: order-success.php?id=$order_id");
        exit();
    }
}

$site_name = "Long Hoàn";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .checkout-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .checkout-grid { display: grid; grid-template-columns: 1fr 400px; gap: 30px; }
        .checkout-form { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
        .checkout-form h2 { color: #1e5631; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #1e5631; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #1e5631; outline: none; box-shadow: 0 0 0 3px rgba(30,86,49,0.1); }
        .order-summary { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); height: fit-content; position: sticky; top: 20px; }
        .order-summary h2 { color: #1e5631; margin-bottom: 20px; }
        .order-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee; }
        .order-item-name { flex: 1; }
        .order-item-qty { color: #666; margin: 0 15px; }
        .order-total { margin-top: 20px; padding-top: 20px; border-top: 2px solid #1e5631; }
        .order-total .row { display: flex; justify-content: space-between; padding: 8px 0; }
        .order-total .total { font-size: 22px; font-weight: bold; color: #1e5631; }
        .btn-checkout { width: 100%; padding: 15px; background: #1e5631; color: white; border: none; border-radius: 10px; font-size: 18px; font-weight: bold; cursor: pointer; margin-top: 20px; }
        .btn-checkout:hover { background: #143d22; }
        .payment-methods { display: grid; gap: 10px; }
        .payment-method { display: flex; align-items: center; padding: 15px; border: 2px solid #ddd; border-radius: 10px; cursor: pointer; }
        .payment-method:has(input:checked) { border-color: #1e5631; background: #f0f7f0; }
        .payment-method input { margin-right: 15px; }
        .payment-method i { font-size: 24px; margin-right: 15px; color: #1e5631; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-error { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="header-main">
        <div class="container">
            <div class="logo">
                <a href="index.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-plus-circle"></i>
                    <h1><?php echo $site_name; ?></h1>
                </a>
            </div>
        </div>
    </header>

    <div class="checkout-container">
        <h1 style="color: #1e5631; margin-bottom: 30px;"><i class="fas fa-credit-card"></i> Thanh toán</h1>
        
        <?php if ($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="checkout-grid">
                <div class="checkout-form">
                    <h2><i class="fas fa-user"></i> Thông tin giao hàng</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Họ tên *</label>
                            <input type="text" name="ho_ten" required value="<?php echo htmlspecialchars($user_info['HoTen'] ?? $user_name); ?>">
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại *</label>
                            <input type="tel" name="sdt" required value="<?php echo htmlspecialchars($user_info['SoDienThoai'] ?? ''); ?>" placeholder="0123.456.789">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Địa chỉ giao hàng *</label>
                        <textarea name="dia_chi" rows="3" required placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"><?php echo htmlspecialchars($user_info['DiaChi'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Ghi chú</label>
                        <textarea name="ghi_chu" rows="2" placeholder="Ghi chú cho đơn hàng (không bắt buộc)"></textarea>
                    </div>

                    <h2 style="margin-top: 30px;"><i class="fas fa-wallet"></i> Phương thức thanh toán</h2>
                    
                    <div class="payment-methods">
                        <label class="payment-method">
                            <input type="radio" name="phuong_thuc" value="COD" checked>
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <strong>Thanh toán khi nhận hàng (COD)</strong>
                                <p style="margin: 0; font-size: 13px; color: #666;">Thanh toán bằng tiền mặt khi nhận hàng</p>
                            </div>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="phuong_thuc" value="Banking">
                            <i class="fas fa-university"></i>
                            <div>
                                <strong>Chuyển khoản ngân hàng</strong>
                                <p style="margin: 0; font-size: 13px; color: #666;">Chuyển khoản trước khi giao hàng</p>
                            </div>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="phuong_thuc" value="MoMo">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <strong>Ví MoMo</strong>
                                <p style="margin: 0; font-size: 13px; color: #666;">Thanh toán qua ví điện tử MoMo</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="order-summary">
                    <h2><i class="fas fa-shopping-bag"></i> Đơn hàng</h2>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="order-item">
                            <span class="order-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                            <span class="order-item-qty">x<?php echo $item['quantity']; ?></span>
                            <span><?php echo number_format($item['total'], 0, ',', '.'); ?>đ</span>
                        </div>
                    <?php endforeach; ?>

                    <div class="order-total">
                        <div class="row">
                            <span>Tạm tính:</span>
                            <span><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                        </div>
                        <div class="row">
                            <span>Phí vận chuyển:</span>
                            <span><?php echo $shipping == 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.') . 'đ'; ?></span>
                        </div>
                        <div class="row total">
                            <span>Tổng cộng:</span>
                            <span><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-checkout">
                        <i class="fas fa-check"></i> Đặt hàng
                    </button>
                    
                    <a href="cart.php" style="display: block; text-align: center; margin-top: 15px; color: #1e5631;">
                        <i class="fas fa-arrow-left"></i> Quay lại giỏ hàng
                    </a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>
