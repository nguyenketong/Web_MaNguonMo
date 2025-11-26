<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

// Thống kê thanh toán
$total_revenue = $conn->query("SELECT SUM(TongTien) as total FROM don_hang WHERE TrangThai = 'Hoàn thành'")->fetch_assoc()['total'] ?? 0;
$pending_payment = $conn->query("SELECT SUM(TongTien) as total FROM don_hang WHERE TrangThai = 'Chờ xử lý'")->fetch_assoc()['total'] ?? 0;
$total_orders = $conn->query("SELECT COUNT(*) as total FROM don_hang")->fetch_assoc()['total'];

// Lấy danh sách thanh toán
$sql = "SELECT dh.*, nd.HoTen, nd.Email 
        FROM don_hang dh 
        LEFT JOIN nguoi_dung nd ON dh.MaNguoiDung = nd.MaNguoiDung 
        ORDER BY dh.NgayDatHang DESC 
        LIMIT 50";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Thanh Toán</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <h1>Quản Lý Thanh Toán</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e8f5e9;">
                        <i class="fas fa-money-bill-wave" style="color: #388e3c;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_revenue, 0, ',', '.'); ?>đ</h3>
                        <p>Tổng doanh thu</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3e0;">
                        <i class="fas fa-clock" style="color: #f57c00;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($pending_payment, 0, ',', '.'); ?>đ</h3>
                        <p>Chờ thanh toán</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd;">
                        <i class="fas fa-shopping-cart" style="color: #1976d2;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_orders; ?></h3>
                        <p>Tổng đơn hàng</p>
                    </div>
                </div>
            </div>
            
            <div class="table-container" style="margin-top: 30px;">
                <div class="table-header">
                    <h2>Lịch sử thanh toán</h2>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã ĐH</th>
                            <th>Khách hàng</th>
                            <th>Số tiền</th>
                            <th>Phương thức</th>
                            <th>Trạng thái</th>
                            <th>Ngày</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['MaDonHang']; ?></td>
                                    <td><?php echo htmlspecialchars($row['HoTen']); ?></td>
                                    <td><strong><?php echo number_format($row['TongTien'], 0, ',', '.'); ?>đ</strong></td>
                                    <td><?php echo htmlspecialchars($row['PhuongThucThanhToan'] ?? 'COD'); ?></td>
                                    <td>
                                        <?php
                                        $badge_class = 'secondary';
                                        if ($row['TrangThai'] == 'Hoàn thành') $badge_class = 'success';
                                        elseif ($row['TrangThai'] == 'Đã hủy') $badge_class = 'danger';
                                        ?>
                                        <span class="badge badge-<?php echo $badge_class; ?>">
                                            <?php echo $row['TrangThai']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['NgayDatHang'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">Chưa có giao dịch nào</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
