<?php
session_start();

if (!isset($_SESSION['user_logged_in'])) {
    header('Location: ../login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoten = trim($_POST['hoten']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $matkhau = $_POST['matkhau'];
    $vaitro = $_POST['vaitro'];
    
    if (empty($hoten) || empty($email)) {
        $msg = "Vui lòng nhập đầy đủ thông tin!";
        $msg_type = "error";
    } else {
        if (!empty($matkhau)) {
            $sql = "UPDATE nguoi_dung SET HoTen=?, Email=?, SoDienThoai=?, MatKhau=?, VaiTro=? WHERE MaNguoiDung=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $hoten, $email, $sdt, $matkhau, $vaitro, $id);
        } else {
            $sql = "UPDATE nguoi_dung SET HoTen=?, Email=?, SoDienThoai=?, VaiTro=? WHERE MaNguoiDung=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $hoten, $email, $sdt, $vaitro, $id);
        }
        
        if ($stmt->execute()) {
            header('Location: users.php');
            exit();
        } else {
            $msg = "Có lỗi xảy ra!";
            $msg_type = "error";
        }
    }
}

$user = $conn->query("SELECT * FROM nguoi_dung WHERE MaNguoiDung = $id")->fetch_assoc();
if (!$user) {
    die("Người dùng không tồn tại!");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Người Dùng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Sửa Thông Tin Người Dùng</h1>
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
                        <input type="text" name="hoten" value="<?php echo htmlspecialchars($user['HoTen']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="text" name="sdt" value="<?php echo htmlspecialchars($user['SoDienThoai']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Mật khẩu mới (để trống nếu không đổi)</label>
                        <input type="password" name="matkhau">
                    </div>
                    
                    <div class="form-group">
                        <label>Vai trò</label>
                        <select name="vaitro">
                            <option value="user" <?php echo $user['VaiTro'] == 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?php echo $user['VaiTro'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            <option value="locked" <?php echo $user['VaiTro'] == 'locked' ? 'selected' : ''; ?>>Locked</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật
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
