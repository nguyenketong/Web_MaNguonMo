<?php
session_start();

if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$user_id = $_SESSION['user_id'];
$order_id = intval($_GET['id'] ?? 0);

// Lấy đơn hàng (kiểm tra quyền sở hữu)
$order = $conn->query("SELECT * FROM don_hang WHERE MaDonHang = $order_id AND MaNguoiDung = $user_id")->fetch_assoc();

if (!$order) {
    header('Location: profile.php?tab=orders');
    exit();
}

// Lấy chi tiết đơn hàng
$items = $conn->query("SELECT ct.*, t.TenThuoc, t.HinhAnh FROM chi_tiet_don_hang ct JOIN thuoc t ON ct.MaThuoc = t.MaThuoc WHERE ct.MaDonHang = $order_id");

$site_name = "Long Hoàn";

$status_class = '';
switch ($order['TrangThai']) {
    case 'Chờ xử lý': $status_class = 'status-pending'; break;
    case 'Đang xử lý': $status_class = 'status-processing'; break;
    case 'Đang giao': $status_class = 'status-shipping'; break;
    case 'Hoàn thành': $status_class = 'status-completed'; break;
    case 'Đã hủy': $status_class = 'status-cancelled'; break;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng #<?php echo $order_id; ?> - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .order-container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .order-card { background: white; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); overflow: hidden; }
        .order-header { background: linear-gradient(135deg, #1e5631, #2d7a46); color: white; padding: 25px 30px; display: flex; justify-content: space-between; align-items: center; }
        .order-header h1 { font-size: 24px; }
        .order-status { padding: 8px 20px; border-radius: 20px; font-weight: 600; }
        .status-pending { background: #fff3e0; color: #e65100; }
        .status-processing { background: #e3f2fd; color: #1565c0; }
        .status-shipping { background: #f3e5f5; color: #7b1fa2; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }
        .order-body { padding: 30px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .info-box h3 { color: #1e5631; margin-bottom: 15px; font-size: 16px; }
        .info-box p { margin: 8px 0; color: #555; }
        .info-box strong { color: #333; }
        .order-items { border: 1px solid #eee; border-radius: 10px; overflow: hidden; }
        .order-item { display: grid; grid-template-columns: 80px 1fr 100px 100px; gap: 20px; padding: 15px; border-bottom: 1px solid #eee; align-items: center; }
        .order-item:last-child { border-bottom: none; }
        .order-item img { width: 80px; height: 80px; object-fit: contain; border-radius: 8px; background: #f5f5f5; }
        .order-item-name { font-weight: 600; color: #333; }
        .order-total { margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 10px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .total-row.final { font-size: 20px; font-weight: bold; color: #1e5631; border-top: 2px solid #1e5631; margin-top: 10px; padding-top: 15px; }
        .btn { padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }
        .btn-secondary { background: #f5f5f5; color: #333; }
    </style>
</head>
<body>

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

    <div class="order-container">
        <a href="profile.php?tab=orders" class="btn btn-secondary" style="margin-bottom: 20px;">
            <i class="fas fa-arrow-left"></i> Quay lại đơn hàng
        </a>

        <div class="order-card">
            <div class="order-header">
                <h1><i class="fas fa-receipt"></i> Đơn hàng #<?php echo $order_id; ?></h1>
                <span class="order-status <?php echo $status_class; ?>"><?php echo $order['TrangThai']; ?></span>
            </div>

            <div class="order-body">
                <div class="info-grid">
                    <div class="info-box">
                        <h3><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h3>
                        <p><strong>Mã đơn:</strong> #<?php echo $order_id; ?></p>
                        <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['NgayDatHang'])); ?></p>
                        <p><strong>Thanh toán:</strong> <?php echo $order['PhuongThucThanhToan']; ?></p>
                    </div>
                    <div class="info-box">
                        <h3><i class="fas fa-truck"></i> Địa chỉ giao hàng</h3>
                        <p><?php echo htmlspecialchars($order['DiaChiGiaoHang']); ?></p>
                    </div>
                </div>

                <h3 style="color: #1e5631; margin-bottom: 15px;"><i class="fas fa-box"></i> Sản phẩm</h3>
                <div class="order-items">
                    <?php 
                    $subtotal = 0;
                    while ($item = $items->fetch_assoc()): 
                        $subtotal += $item['ThanhTien'];
                    ?>
                        <div class="order-item">
                            <img src="<?php echo $item['HinhAnh'] ?: 'https://via.placeholder.com/80'; ?>" alt="">
                            <div>
                                <div class="order-item-name"><?php echo htmlspecialchars($item['TenThuoc']); ?></div>
                                <div style="color: #666; font-size: 14px;">Đơn giá: <?php echo number_format($item['DonGia'], 0, ',', '.'); ?>đ</div>
                            </div>
                            <div style="text-align: center;">x<?php echo $item['SoLuong']; ?></div>
                            <div style="text-align: right; font-weight: bold; color: #1e5631;">
                                <?php echo number_format($item['ThanhTien'], 0, ',', '.'); ?>đ
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="order-total">
                    <?php 
                    $shipping = $subtotal >= 500000 ? 0 : 30000;
                    ?>
                    <div class="total-row">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="total-row">
                        <span>Phí vận chuyển:</span>
                        <span><?php echo $shipping == 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.') . 'đ'; ?></span>
                    </div>
                    <div class="total-row final">
                        <span>Tổng cộng:</span>
                        <span><?php echo number_format($order['TongTien'], 0, ',', '.'); ?>đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
