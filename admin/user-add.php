<?php
session_start();

if (!isset($_SESSION['user_logged_in'])) {
    header('Location: ../login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoten = trim($_POST['hoten']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $matkhau = $_POST['matkhau'];
    $vaitro = $_POST['vaitro'];
    $ngaytao = date('Y-m-d H:i:s');
    
    if (empty($hoten) || empty($email) || empty($matkhau)) {
        $msg = "Vui lòng nhập đầy đủ thông tin!";
        $msg_type = "error";
    } else {
        $check = $conn->query("SELECT * FROM nguoi_dung WHERE Email = '$email'");
        if ($check->num_rows > 0) {
            $msg = "Email đã tồn tại!";
            $msg_type = "error";
        } else {
            $sql = "INSERT INTO nguoi_dung (HoTen, Email, SoDienThoai, MatKhau, VaiTro, NgayTao) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $hoten, $email, $sdt, $matkhau, $vaitro, $ngaytao);
            
            if ($stmt->execute()) {
                header('Location: users.php');
                exit();
            } else {
                $msg = "Có lỗi xảy ra!";
                $msg_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Người Dùng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Thêm Người Dùng Mới</h1>
                <a href="users.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Họ và tên *</label>
                        <input type="text" name="hoten" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="text" name="sdt">
                    </div>
                    
                    <div class="form-group">
                        <label>Mật khẩu *</label>
                        <input type="password" name="matkhau" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Vai trò</label>
                        <select name="vaitro">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lưu
                        </button>
                        <a href="users.php" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
