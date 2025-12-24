<?php
session_start();

$order_id = intval($_GET['id'] ?? 0);
if ($order_id <= 0) { header('Location: index.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$order = $conn->query("SELECT * FROM don_hang WHERE MaDonHang = $order_id")->fetch_assoc();
if (!$order) { header('Location: index.php'); exit(); }

$items = $conn->query("SELECT ct.*, t.TenThuoc FROM chi_tiet_don_hang ct JOIN thuoc t ON ct.MaThuoc = t.MaThuoc WHERE ct.MaDonHang = $order_id");

$site_name = "Long Hoàn";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .success-container { max-width: 700px; margin: 60px auto; padding: 0 20px; text-align: center; }
        .success-icon { width: 120px; height: 120px; background: #e8f5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; }
        .success-icon i { font-size: 60px; color: #4caf50; }
        .success-title { font-size: 32px; color: #1e5631; margin-bottom: 15px; }
        .success-subtitle { color: #666; font-size: 18px; margin-bottom: 30px; }
        .order-info { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); text-align: left; margin-bottom: 30px; }
        .order-info h3 { color: #1e5631; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #1e5631; }
        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .info-row:last-child { border-bottom: none; }
        .info-row strong { color: #1e5631; }
        .order-items { margin-top: 20px; }
        .order-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .total-row { font-size: 20px; font-weight: bold; color: #1e5631; margin-top: 15px; padding-top: 15px; border-top: 2px solid #1e5631; }
        .action-buttons { display: flex; gap: 15px; justify-content: center; }
        .btn { padding: 15px 30px; border-radius: 10px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .btn-primary { background: #1e5631; color: white; }
        .btn-primary:hover { background: #143d22; }
        .btn-secondary { background: #f5f5f5; color: #333; }
        .btn-secondary:hover { background: #e0e0e0; }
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

    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1 class="success-title">Đặt hàng thành công!</h1>
        <p class="success-subtitle">Cảm ơn bạn đã mua hàng tại <?php echo $site_name; ?>. Đơn hàng của bạn đang được xử lý.</p>

        <div class="order-info">
            <h3><i class="fas fa-receipt"></i> Thông tin đơn hàng #<?php echo $order_id; ?></h3>
            
            <div class="info-row">
                <span>Mã đơn hàng:</span>
                <strong>#<?php echo $order_id; ?></strong>
            </div>
            <div class="info-row">
                <span>Ngày đặt:</span>
                <span><?php echo date('d/m/Y H:i', strtotime($order['NgayDatHang'])); ?></span>
            </div>
            <div class="info-row">
                <span>Trạng thái:</span>
                <span style="background: #fff3e0; color: #e65100; padding: 5px 15px; border-radius: 20px; font-size: 14px;">
                    <?php echo $order['TrangThai']; ?>
                </span>
            </div>
            <div class="info-row">
                <span>Phương thức thanh toán:</span>
                <span><?php echo $order['PhuongThucThanhToan']; ?></span>
            </div>
            <div class="info-row">
                <span>Địa chỉ giao hàng:</span>
                <span><?php echo htmlspecialchars($order['DiaChiGiaoHang']); ?></span>
            </div>

            <div class="order-items">
                <h4 style="margin: 20px 0 15px; color: #333;">Chi tiết đơn hàng:</h4>
                <?php while ($item = $items->fetch_assoc()): ?>
                    <div class="order-item">
                        <span><?php echo htmlspecialchars($item['TenThuoc']); ?> x <?php echo $item['SoLuong']; ?></span>
                        <span><?php echo number_format($item['ThanhTien'], 0, ',', '.'); ?>đ</span>
                    </div>
                <?php endwhile; ?>
                
                <div class="info-row total-row">
                    <span>Tổng cộng:</span>
                    <span><?php echo number_format($order['TongTien'], 0, ',', '.'); ?>đ</span>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Về trang chủ
            </a>
            <a href="my-orders.php" class="btn btn-secondary">
                <i class="fas fa-list"></i> Xem đơn hàng
            </a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
