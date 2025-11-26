<?php
session_start();

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Kết nối database
$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Kiểm tra quyền admin
$user_id = $_SESSION['user_id'] ?? 0;

if ($user_id == 0) {
    die("Vui lòng đăng nhập lại!");
}

$check_admin = $conn->query("SELECT VaiTro FROM nguoi_dung WHERE MaNguoiDung = $user_id");

if (!$check_admin || $check_admin->num_rows == 0) {
    die("Tài khoản không tồn tại! <br><a href='../login.php'>Đăng nhập lại</a>");
}

$user_data = $check_admin->fetch_assoc();

if ($user_data['VaiTro'] !== 'admin') {
    die("Bạn không có quyền truy cập trang này! <br><a href='../index.php'>Về trang chủ</a>");
}

// Thống kê
$total_users = $conn->query("SELECT COUNT(*) as total FROM nguoi_dung")->fetch_assoc()['total'];
$total_admin = $conn->query("SELECT COUNT(*) as total FROM nguoi_dung WHERE VaiTro = 'admin'")->fetch_assoc()['total'];
$total_user = $conn->query("SELECT COUNT(*) as total FROM nguoi_dung WHERE VaiTro = 'user'")->fetch_assoc()['total'];
$total_products = $conn->query("SELECT COUNT(*) as total FROM thuoc")->fetch_assoc()['total'];
$total_orders = $conn->query("SELECT COUNT(*) as total FROM don_hang")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(TongTien) as total FROM don_hang WHERE TrangThai = 'Hoàn thành'")->fetch_assoc()['total'] ?? 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị - Long Hoàn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <h1>Dashboard</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd;">
                        <i class="fas fa-users" style="color: #1976d2;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_users; ?></h3>
                        <p>Tổng người dùng</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f3e5f5;">
                        <i class="fas fa-pills" style="color: #7b1fa2;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_products; ?></h3>
                        <p>Sản phẩm thuốc</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3e0;">
                        <i class="fas fa-shopping-cart" style="color: #f57c00;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_orders; ?></h3>
                        <p>Đơn hàng</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e8f5e9;">
                        <i class="fas fa-money-bill-wave" style="color: #388e3c;"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_revenue, 0, ',', '.'); ?>đ</h3>
                        <p>Doanh thu</p>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Thao tác nhanh</h2>
                <div class="action-buttons">
                    <a href="users.php" class="action-btn">
                        <i class="fas fa-users"></i>
                        <span>Quản lý người dùng</span>
                    </a>
                    <a href="products.php" class="action-btn">
                        <i class="fas fa-pills"></i>
                        <span>Quản lý thuốc</span>
                    </a>
                    <a href="orders.php" class="action-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Quản lý đơn hàng</span>
                    </a>
                    <a href="payments.php" class="action-btn">
                        <i class="fas fa-credit-card"></i>
                        <span>Thanh toán</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
