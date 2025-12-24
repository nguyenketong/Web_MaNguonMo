<?php
session_start();

if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$user_id = $_SESSION['user_id'];
$msg = ""; $msg_type = "";

// Lấy thông tin user
$user = $conn->query("SELECT * FROM nguoi_dung WHERE MaNguoiDung = $user_id")->fetch_assoc();

// Xử lý cập nhật thông tin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $ho_ten = trim($_POST['ho_ten']);
    $sdt = trim($_POST['sdt']);
    $dia_chi = trim($_POST['dia_chi']);
    
    $stmt = $conn->prepare("UPDATE nguoi_dung SET HoTen = ?, SoDienThoai = ?, DiaChi = ? WHERE MaNguoiDung = ?");
    $stmt->bind_param("sssi", $ho_ten, $sdt, $dia_chi, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $ho_ten;
        $msg = "Cập nhật thông tin thành công!";
        $msg_type = "success";
        $user['HoTen'] = $ho_ten;
        $user['SoDienThoai'] = $sdt;
        $user['DiaChi'] = $dia_chi;
    }
    $stmt->close();
}

// Xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    if ($user['MatKhau'] !== $current_pass) {
        $msg = "Mật khẩu hiện tại không đúng!";
        $msg_type = "error";
    } elseif (strlen($new_pass) < 6) {
        $msg = "Mật khẩu mới phải có ít nhất 6 ký tự!";
        $msg_type = "error";
    } elseif ($new_pass !== $confirm_pass) {
        $msg = "Mật khẩu xác nhận không khớp!";
        $msg_type = "error";
    } else {
        $stmt = $conn->prepare("UPDATE nguoi_dung SET MatKhau = ? WHERE MaNguoiDung = ?");
        $stmt->bind_param("si", $new_pass, $user_id);
        if ($stmt->execute()) {
            $msg = "Đổi mật khẩu thành công!";
            $msg_type = "success";
        }
        $stmt->close();
    }
}

// Thống kê đơn hàng
$total_orders = $conn->query("SELECT COUNT(*) as total FROM don_hang WHERE MaNguoiDung = $user_id")->fetch_assoc()['total'];
$completed_orders = $conn->query("SELECT COUNT(*) as total FROM don_hang WHERE MaNguoiDung = $user_id AND TrangThai = 'Hoàn thành'")->fetch_assoc()['total'];
$total_spent = $conn->query("SELECT SUM(TongTien) as total FROM don_hang WHERE MaNguoiDung = $user_id AND TrangThai = 'Hoàn thành'")->fetch_assoc()['total'] ?? 0;

// Đơn hàng gần đây
$recent_orders = $conn->query("SELECT * FROM don_hang WHERE MaNguoiDung = $user_id ORDER BY NgayDatHang DESC LIMIT 5");

$site_name = "Long Hoàn";
$tab = $_GET['tab'] ?? 'info';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tài khoản của tôi - <?php echo $site_name; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .profile-grid { display: grid; grid-template-columns: 280px 1fr; gap: 30px; }
        
        .profile-sidebar { background: white; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); overflow: hidden; height: fit-content; }
        .profile-header { background: linear-gradient(135deg, #1e5631, #2d7a46); color: white; padding: 30px; text-align: center; }
        .profile-avatar { width: 100px; height: 100px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 48px; color: #1e5631; }
        .profile-name { font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .profile-email { font-size: 14px; opacity: 0.9; }
        
        .profile-menu { padding: 15px 0; }
        .profile-menu a { display: flex; align-items: center; gap: 12px; padding: 15px 25px; color: #333; text-decoration: none; transition: 0.3s; border-left: 3px solid transparent; }
        .profile-menu a:hover, .profile-menu a.active { background: #f0f7f0; color: #1e5631; border-left-color: #1e5631; }
        .profile-menu a i { width: 20px; }
        
        .profile-content { background: white; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); padding: 30px; }
        .profile-content h2 { color: #1e5631; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #1e5631; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: center; }
        .stat-card i { font-size: 32px; color: #1e5631; margin-bottom: 10px; }
        .stat-card h3 { font-size: 28px; color: #333; margin: 10px 0 5px; }
        .stat-card p { color: #666; font-size: 14px; }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        .form-group input:focus, .form-group textarea:focus { border-color: #1e5631; outline: none; box-shadow: 0 0 0 3px rgba(30,86,49,0.1); }
        .form-group input:disabled { background: #f5f5f5; }
        
        .btn { padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn-primary { background: #1e5631; color: white; }
        .btn-primary:hover { background: #143d22; }
        
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .alert-error { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }
        
        .order-mini { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee; }
        .order-mini:last-child { border-bottom: none; }
        .order-status { padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fff3e0; color: #e65100; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }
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
            <div class="header-actions">
                <a href="cart.php" class="action-item" style="text-decoration: none; color: inherit;">
                    <i class="fas fa-shopping-cart"></i>
                    <div><small>Giỏ hàng</small><strong><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?> SP</strong></div>
                </a>
            </div>
        </div>
    </header>

    <div class="profile-container">
        <?php if ($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>">
                <i class="fas fa-<?php echo $msg_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="profile-grid">
            <!-- Sidebar -->
            <div class="profile-sidebar">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="<?php echo $user['avatar']; ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div class="profile-name"><?php echo htmlspecialchars($user['HoTen']); ?></div>
                    <div class="profile-email"><?php echo htmlspecialchars($user['Email']); ?></div>
                </div>
                <div class="profile-menu">
                    <a href="?tab=info" class="<?php echo $tab == 'info' ? 'active' : ''; ?>">
                        <i class="fas fa-user"></i> Thông tin cá nhân
                    </a>
                    <a href="?tab=orders" class="<?php echo $tab == 'orders' ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-bag"></i> Đơn hàng của tôi
                    </a>
                    <a href="?tab=password" class="<?php echo $tab == 'password' ? 'active' : ''; ?>">
                        <i class="fas fa-lock"></i> Đổi mật khẩu
                    </a>
                    <a href="index.php">
                        <i class="fas fa-home"></i> Về trang chủ
                    </a>
                    <a href="logout.php" style="color: #c62828;">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="profile-content">
                <?php if ($tab == 'info'): ?>
                    <h2><i class="fas fa-user"></i> Thông tin cá nhân</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <i class="fas fa-shopping-bag"></i>
                            <h3><?php echo $total_orders; ?></h3>
                            <p>Tổng đơn hàng</p>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-check-circle"></i>
                            <h3><?php echo $completed_orders; ?></h3>
                            <p>Đã hoàn thành</p>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-money-bill-wave"></i>
                            <h3><?php echo number_format($total_spent, 0, ',', '.'); ?>đ</h3>
                            <p>Tổng chi tiêu</p>
                        </div>
                    </div>

                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Họ tên</label>
                                <input type="text" name="ho_ten" value="<?php echo htmlspecialchars($user['HoTen']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" value="<?php echo htmlspecialchars($user['Email']); ?>" disabled>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-phone"></i> Số điện thoại</label>
                                <input type="tel" name="sdt" value="<?php echo htmlspecialchars($user['SoDienThoai'] ?? ''); ?>" placeholder="0123.456.789">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-calendar"></i> Ngày tham gia</label>
                                <input type="text" value="<?php echo date('d/m/Y', strtotime($user['NgayTao'])); ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
                            <textarea name="dia_chi" rows="3" placeholder="Nhập địa chỉ giao hàng mặc định"><?php echo htmlspecialchars($user['DiaChi'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật thông tin
                        </button>
                    </form>

                <?php elseif ($tab == 'orders'): ?>
                    <h2><i class="fas fa-shopping-bag"></i> Đơn hàng của tôi</h2>
                    
                    <?php 
                    $all_orders = $conn->query("SELECT * FROM don_hang WHERE MaNguoiDung = $user_id ORDER BY NgayDatHang DESC");
                    if ($all_orders->num_rows > 0): 
                    ?>
                        <?php while ($order = $all_orders->fetch_assoc()): 
                            $status_class = '';
                            switch ($order['TrangThai']) {
                                case 'Chờ xử lý': $status_class = 'status-pending'; break;
                                case 'Hoàn thành': $status_class = 'status-completed'; break;
                                case 'Đã hủy': $status_class = 'status-cancelled'; break;
                                default: $status_class = 'status-pending';
                            }
                        ?>
                            <div class="order-mini">
                                <div>
                                    <strong style="color: #1e5631;">Đơn #<?php echo $order['MaDonHang']; ?></strong>
                                    <span style="color: #666; margin-left: 15px;"><?php echo date('d/m/Y H:i', strtotime($order['NgayDatHang'])); ?></span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <strong><?php echo number_format($order['TongTien'], 0, ',', '.'); ?>đ</strong>
                                    <span class="order-status <?php echo $status_class; ?>"><?php echo $order['TrangThai']; ?></span>
                                    <a href="order-detail.php?id=<?php echo $order['MaDonHang']; ?>" style="color: #1e5631;">
                                        <i class="fas fa-eye"></i> Xem
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #999;">
                            <i class="fas fa-shopping-bag" style="font-size: 60px; margin-bottom: 15px;"></i>
                            <p>Bạn chưa có đơn hàng nào</p>
                            <a href="index.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block; text-decoration: none;">
                                Mua sắm ngay
                            </a>
                        </div>
                    <?php endif; ?>

                <?php elseif ($tab == 'password'): ?>
                    <h2><i class="fas fa-lock"></i> Đổi mật khẩu</h2>
                    
                    <?php if ($_SESSION['login_method'] ?? '' == 'google'): ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <i class="fab fa-google" style="font-size: 60px; color: #4285f4; margin-bottom: 15px;"></i>
                            <p>Bạn đang đăng nhập bằng tài khoản Google.</p>
                            <p>Không thể đổi mật khẩu cho tài khoản này.</p>
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="form-group">
                                <label><i class="fas fa-lock"></i> Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" required placeholder="Nhập mật khẩu hiện tại">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-key"></i> Mật khẩu mới</label>
                                <input type="password" name="new_password" required minlength="6" placeholder="Tối thiểu 6 ký tự">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-key"></i> Xác nhận mật khẩu mới</label>
                                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu mới">
                            </div>
                            <button type="submit" name="change_password" class="btn btn-primary">
                                <i class="fas fa-save"></i> Đổi mật khẩu
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
