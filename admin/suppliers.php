<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$msg = ""; $msg_type = "";

// Thêm nhà cung cấp
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $ten = trim($_POST['ten']);
    $diachi = trim($_POST['diachi']);
    $sdt = trim($_POST['sdt']);
    $email = trim($_POST['email']);
    $nguoi_lh = trim($_POST['nguoi_lh']);
    
    $stmt = $conn->prepare("INSERT INTO nha_cung_cap (TenNCC, DiaChi, SoDienThoai, Email, NguoiLienHe) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $ten, $diachi, $sdt, $email, $nguoi_lh);
    if ($stmt->execute()) { $msg = "Thêm nhà cung cấp thành công!"; $msg_type = "success"; }
    $stmt->close();
}

// Xóa
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("UPDATE nha_cung_cap SET TrangThai = 'inactive' WHERE MaNCC = $id");
    $msg = "Đã xóa nhà cung cấp!"; $msg_type = "success";
}

$result = $conn->query("SELECT * FROM nha_cung_cap WHERE TrangThai = 'active' ORDER BY MaNCC DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Nhà Cung Cấp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="dashboard-container">
            <div class="page-header">
                <h1><i class="fas fa-truck"></i> Quản Lý Nhà Cung Cấp</h1>
            </div>
            
            <?php if ($msg): ?><div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div><?php endif; ?>

            <div class="form-container">
                <h2><i class="fas fa-plus-circle"></i> Thêm Nhà Cung Cấp</h2>
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Tên nhà cung cấp *</label>
                            <input type="text" name="ten" required placeholder="Công ty Dược phẩm ABC">
                        </div>
                        <div class="form-group">
                            <label>Người liên hệ</label>
                            <input type="text" name="nguoi_lh" placeholder="Nguyễn Văn A">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <input type="text" name="diachi" placeholder="123 Đường ABC, Quận 1, TP.HCM">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="sdt" placeholder="0123.456.789">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="contact@company.com">
                        </div>
                    </div>
                    <button type="submit" name="add" class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
                </form>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên NCC</th>
                            <th>Địa chỉ</th>
                            <th>SĐT</th>
                            <th>Email</th>
                            <th>Người LH</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['MaNCC']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['TenNCC']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['DiaChi'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['SoDienThoai'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['Email'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['NguoiLienHe'] ?? '-'); ?></td>
                            <td>
                                <a href="?delete=<?php echo $row['MaNCC']; ?>" class="btn-icon btn-delete" onclick="return confirm('Xóa NCC này?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
