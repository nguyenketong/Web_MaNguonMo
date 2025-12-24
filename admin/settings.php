<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$msg = ""; $msg_type = "";
$tab = $_GET['tab'] ?? 'general';

// Kiểm tra bảng cai_dat tồn tại
$table_check = $conn->query("SHOW TABLES LIKE 'cai_dat'");
if ($table_check->num_rows == 0) {
    $conn->query("CREATE TABLE cai_dat (
        MaCaiDat INT AUTO_INCREMENT PRIMARY KEY,
        TenCaiDat VARCHAR(100) UNIQUE NOT NULL,
        GiaTri TEXT,
        MoTa VARCHAR(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// Cập nhật cài đặt
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $key = $conn->real_escape_string($key);
        $value = $conn->real_escape_string($value);
        
        $check = $conn->query("SELECT * FROM cai_dat WHERE TenCaiDat = '$key'");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE cai_dat SET GiaTri = '$value' WHERE TenCaiDat = '$key'");
        } else {
            $conn->query("INSERT INTO cai_dat (TenCaiDat, GiaTri) VALUES ('$key', '$value')");
        }
    }
    $msg = "Cập nhật cài đặt thành công!"; $msg_type = "success";
}

// Lấy cài đặt hiện tại
$settings = [];
$result = $conn->query("SELECT * FROM cai_dat");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $settings[$row['TenCaiDat']] = $row['GiaTri'];
    }
}

// Giá trị mặc định
$defaults = [
    'ten_nha_thuoc' => 'Nhà Thuốc Long Hoàn',
    'slogan' => 'Sức khỏe của bạn là ưu tiên của chúng tôi',
    'dia_chi' => '123 Đường ABC, Quận 1, TP.HCM',
    'so_dien_thoai' => '0123.456.7890',
    'email' => 'longhoan@gmail.com',
    'hotline' => '1900.1234',
    'facebook' => '',
    'zalo' => '',
    'phi_van_chuyen' => '30000',
    'mien_phi_ship_tu' => '500000',
    'thue_vat' => '0',
    'gio_mo_cua' => '07:00 - 22:00',
    'so_san_pham_trang' => '12',
    'cho_phep_dang_ky' => '1',
    'cho_phep_danh_gia' => '1',
    'bao_tri' => '0'
];

foreach ($defaults as $key => $value) {
    if (!isset($settings[$key])) $settings[$key] = $value;
}

// Thống kê hệ thống
$stats = [
    'users' => $conn->query("SELECT COUNT(*) as c FROM nguoi_dung")->fetch_assoc()['c'],
    'products' => $conn->query("SELECT COUNT(*) as c FROM thuoc")->fetch_assoc()['c'],
    'orders' => $conn->query("SELECT COUNT(*) as c FROM don_hang")->fetch_assoc()['c'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cài Đặt Hệ Thống</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .settings-tabs { display: flex; gap: 5px; margin-bottom: 30px; background: #f5f5f5; padding: 5px; border-radius: 10px; }
        .settings-tabs a { padding: 12px 25px; text-decoration: none; color: #666; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .settings-tabs a:hover { background: #e0e0e0; }
        .settings-tabs a.active { background: #1e5631; color: white; }
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .settings-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .settings-card h3 { color: #1e5631; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e8f5e9; display: flex; align-items: center; gap: 10px; }
        .settings-card h3 i { background: #e8f5e9; padding: 10px; border-radius: 8px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: #1e5631; outline: none; box-shadow: 0 0 0 3px rgba(30,86,49,0.1); }
        .form-group small { color: #999; font-size: 12px; margin-top: 5px; display: block; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .switch-group { display: flex; align-items: center; justify-content: space-between; padding: 15px; background: #f8f9fa; border-radius: 8px; margin-bottom: 15px; }
        .switch-group label { margin: 0; }
        .switch { position: relative; width: 50px; height: 26px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #ccc; border-radius: 26px; transition: 0.3s; }
        .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background: white; border-radius: 50%; transition: 0.3s; }
        input:checked + .slider { background: #1e5631; }
        input:checked + .slider:before { transform: translateX(24px); }
        .info-box { background: #e3f2fd; border: 1px solid #90caf9; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .info-box i { color: #1565c0; margin-right: 10px; }
        .system-info { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
        .system-stat { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: center; }
        .system-stat h4 { font-size: 28px; color: #1e5631; margin-bottom: 5px; }
        .system-stat p { color: #666; font-size: 13px; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="dashboard-container">
            <div class="page-header"><h1><i class="fas fa-cog"></i> Cài Đặt Hệ Thống</h1></div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <i class="fas fa-check-circle"></i> <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <div class="settings-tabs">
                <a href="?tab=general" class="<?php echo $tab == 'general' ? 'active' : ''; ?>"><i class="fas fa-store"></i> Thông tin chung</a>
                <a href="?tab=shipping" class="<?php echo $tab == 'shipping' ? 'active' : ''; ?>"><i class="fas fa-truck"></i> Vận chuyển & Thanh toán</a>
                <a href="?tab=display" class="<?php echo $tab == 'display' ? 'active' : ''; ?>"><i class="fas fa-desktop"></i> Hiển thị</a>
                <a href="?tab=system" class="<?php echo $tab == 'system' ? 'active' : ''; ?>"><i class="fas fa-server"></i> Hệ thống</a>
            </div>

            <form method="POST">
                <?php if ($tab == 'general'): ?>
                <!-- Tab Thông tin chung -->
                <div class="settings-grid">
                    <div class="settings-card">
                        <h3><i class="fas fa-store"></i> Thông tin nhà thuốc</h3>
                        <div class="form-group">
                            <label>Tên nhà thuốc</label>
                            <input type="text" name="settings[ten_nha_thuoc]" value="<?php echo htmlspecialchars($settings['ten_nha_thuoc']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Slogan</label>
                            <input type="text" name="settings[slogan]" value="<?php echo htmlspecialchars($settings['slogan']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <textarea name="settings[dia_chi]" rows="2"><?php echo htmlspecialchars($settings['dia_chi']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Giờ mở cửa</label>
                            <input type="text" name="settings[gio_mo_cua]" value="<?php echo htmlspecialchars($settings['gio_mo_cua']); ?>" placeholder="07:00 - 22:00">
                        </div>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-phone-alt"></i> Thông tin liên hệ</h3>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="settings[so_dien_thoai]" value="<?php echo htmlspecialchars($settings['so_dien_thoai']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Hotline</label>
                            <input type="text" name="settings[hotline]" value="<?php echo htmlspecialchars($settings['hotline']); ?>" placeholder="1900.xxxx">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="settings[email]" value="<?php echo htmlspecialchars($settings['email']); ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Facebook</label>
                                <input type="text" name="settings[facebook]" value="<?php echo htmlspecialchars($settings['facebook']); ?>" placeholder="facebook.com/...">
                            </div>
                            <div class="form-group">
                                <label>Zalo</label>
                                <input type="text" name="settings[zalo]" value="<?php echo htmlspecialchars($settings['zalo']); ?>" placeholder="Số Zalo">
                            </div>
                        </div>
                    </div>
                </div>

                <?php elseif ($tab == 'shipping'): ?>
                <!-- Tab Vận chuyển & Thanh toán -->
                <div class="settings-grid">
                    <div class="settings-card">
                        <h3><i class="fas fa-truck"></i> Cài đặt vận chuyển</h3>
                        <div class="form-group">
                            <label>Phí vận chuyển mặc định (VNĐ)</label>
                            <input type="number" name="settings[phi_van_chuyen]" value="<?php echo $settings['phi_van_chuyen']; ?>">
                            <small>Phí ship áp dụng cho tất cả đơn hàng</small>
                        </div>
                        <div class="form-group">
                            <label>Miễn phí ship cho đơn từ (VNĐ)</label>
                            <input type="number" name="settings[mien_phi_ship_tu]" value="<?php echo $settings['mien_phi_ship_tu']; ?>">
                            <small>Đặt 0 để không áp dụng miễn phí ship</small>
                        </div>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-percent"></i> Thuế & Phí</h3>
                        <div class="form-group">
                            <label>Thuế VAT (%)</label>
                            <input type="number" name="settings[thue_vat]" value="<?php echo $settings['thue_vat']; ?>" min="0" max="100">
                            <small>Đặt 0 nếu không áp dụng thuế</small>
                        </div>
                        <div class="info-box">
                            <i class="fas fa-info-circle"></i>
                            Thuế VAT sẽ được tính thêm vào tổng đơn hàng khi thanh toán.
                        </div>
                    </div>
                </div>

                <?php elseif ($tab == 'display'): ?>
                <!-- Tab Hiển thị -->
                <div class="settings-grid">
                    <div class="settings-card">
                        <h3><i class="fas fa-th-large"></i> Cài đặt hiển thị</h3>
                        <div class="form-group">
                            <label>Số sản phẩm mỗi trang</label>
                            <select name="settings[so_san_pham_trang]">
                                <option value="8" <?php echo $settings['so_san_pham_trang'] == '8' ? 'selected' : ''; ?>>8 sản phẩm</option>
                                <option value="12" <?php echo $settings['so_san_pham_trang'] == '12' ? 'selected' : ''; ?>>12 sản phẩm</option>
                                <option value="16" <?php echo $settings['so_san_pham_trang'] == '16' ? 'selected' : ''; ?>>16 sản phẩm</option>
                                <option value="24" <?php echo $settings['so_san_pham_trang'] == '24' ? 'selected' : ''; ?>>24 sản phẩm</option>
                            </select>
                        </div>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-toggle-on"></i> Tính năng</h3>
                        <div class="switch-group">
                            <label>Cho phép đăng ký tài khoản</label>
                            <label class="switch">
                                <input type="hidden" name="settings[cho_phep_dang_ky]" value="0">
                                <input type="checkbox" name="settings[cho_phep_dang_ky]" value="1" <?php echo $settings['cho_phep_dang_ky'] == '1' ? 'checked' : ''; ?>>
                                <span class="slider"></span>
                            </label>
                        </div>
                        <div class="switch-group">
                            <label>Cho phép đánh giá sản phẩm</label>
                            <label class="switch">
                                <input type="hidden" name="settings[cho_phep_danh_gia]" value="0">
                                <input type="checkbox" name="settings[cho_phep_danh_gia]" value="1" <?php echo $settings['cho_phep_danh_gia'] == '1' ? 'checked' : ''; ?>>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <?php elseif ($tab == 'system'): ?>
                <!-- Tab Hệ thống -->
                <div class="settings-card" style="max-width: 100%;">
                    <h3><i class="fas fa-server"></i> Thông tin hệ thống</h3>
                    
                    <div class="system-info">
                        <div class="system-stat">
                            <h4><?php echo $stats['users']; ?></h4>
                            <p>Người dùng</p>
                        </div>
                        <div class="system-stat">
                            <h4><?php echo $stats['products']; ?></h4>
                            <p>Sản phẩm</p>
                        </div>
                        <div class="system-stat">
                            <h4><?php echo $stats['orders']; ?></h4>
                            <p>Đơn hàng</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <strong>Phiên bản:</strong> 1.0.0 | 
                        <strong>PHP:</strong> <?php echo phpversion(); ?> | 
                        <strong>MySQL:</strong> <?php echo $conn->server_info; ?>
                    </div>

                    <div class="switch-group" style="background: #ffebee; border: 1px solid #ef9a9a;">
                        <div>
                            <label style="color: #c62828;">Chế độ bảo trì</label>
                            <small style="display: block; color: #999;">Khi bật, website sẽ hiển thị thông báo bảo trì cho khách</small>
                        </div>
                        <label class="switch">
                            <input type="hidden" name="settings[bao_tri]" value="0">
                            <input type="checkbox" name="settings[bao_tri]" value="1" <?php echo $settings['bao_tri'] == '1' ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px;">
                        <i class="fas fa-save"></i> Lưu cài đặt
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
