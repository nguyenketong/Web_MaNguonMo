<?php
session_start();

if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$orders = $conn->query("SELECT * FROM don_hang WHERE MaNguoiDung = $user_id ORDER BY NgayDatHang DESC");

$site_name = "Long Hoàn";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .orders-container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .orders-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .orders-header h1 { color: #1e5631; }
        .order-card { background: white; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden; }
        .order-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #f8f9fa; border-bottom: 1px solid #eee; }
        .order-id { font-weight: bold; color: #1e5631; font-size: 18px; }
        .order-date { color: #666; font-size: 14px; }
        .order-status { padding: 5px 15px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .status-pending { background: #fff3e0; color: #e65100; }
        .status-processing { background: #e3f2fd; color: #1565c0; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }
        .order-body { padding: 20px; }
        .order-items { margin-bottom: 15px; }
        .order-item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .order-item:last-child { border-bottom: none; }
        .order-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 2px solid #1e5631; }
        .order-total { font-size: 20px; font-weight: bold; color: #1e5631; }
        .empty-orders { text-align: center; padding: 60px 20px; background: white; border-radius: 15px; }
        .empty-orders i { font-size: 80px; color: #ddd; margin-bottom: 20px; }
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
            <div class="header-actions">
                <div class="action-item">
                    <i class="fas fa-user-circle"></i>
                    <div><small>Xin chào</small><strong><?php echo htmlspecialchars($user_name); ?></strong></div>
                </div>
            </div>
        </div>
    </header>

    <div class="orders-container">
        <div class="orders-header">
            <h1><i class="fas fa-shopping-bag"></i> Đơn hàng của tôi</h1>
            <a href="index.php" style="color: #1e5631; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Tiếp tục mua hàng
            </a>
        </div>

        <?php if ($orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): 
                $status_class = '';
                switch ($order['TrangThai']) {
                    case 'Chờ xử lý': $status_class = 'status-pending'; break;
                    case 'Đang xử lý': $status_class = 'status-processing'; break;
                    case 'Hoàn thành': $status_class = 'status-completed'; break;
                    case 'Đã hủy': $status_class = 'status-cancelled'; break;
                    default: $status_class = 'status-pending';
                }
                
                // Lấy chi tiết đơn hàng
                $items = $conn->query("SELECT ct.*, t.TenThuoc FROM chi_tiet_don_hang ct JOIN thuoc t ON ct.MaThuoc = t.MaThuoc WHERE ct.MaDonHang = {$order['MaDonHang']}");
            ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-id">Đơn hàng #<?php echo $order['MaDonHang']; ?></span>
                            <span class="order-date"> - <?php echo date('d/m/Y H:i', strtotime($order['NgayDatHang'])); ?></span>
                        </div>
                        <span class="order-status <?php echo $status_class; ?>"><?php echo $order['TrangThai']; ?></span>
                    </div>
                    <div class="order-body">
                        <div class="order-items">
                            <?php while ($item = $items->fetch_assoc()): ?>
                                <div class="order-item">
                                    <span><?php echo htmlspecialchars($item['TenThuoc']); ?> x <?php echo $item['SoLuong']; ?></span>
                                    <span><?php echo number_format($item['ThanhTien'], 0, ',', '.'); ?>đ</span>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <div class="order-footer">
                            <div>
                                <small style="color: #666;">Thanh toán: <?php echo $order['PhuongThucThanhToan']; ?></small>
                            </div>
                            <div class="order-total">
                                Tổng: <?php echo number_format($order['TongTien'], 0, ',', '.'); ?>đ
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-orders">
                <i class="fas fa-shopping-bag"></i>
                <h2>Bạn chưa có đơn hàng nào</h2>
                <p style="color: #666; margin-bottom: 20px;">Hãy khám phá các sản phẩm của chúng tôi</p>
                <a href="index.php" style="display: inline-block; padding: 12px 30px; background: #1e5631; color: white; text-decoration: none; border-radius: 8px;">
                    Mua sắm ngay
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>
