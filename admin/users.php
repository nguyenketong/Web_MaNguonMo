<?php
session_start();

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$msg = "";
$msg_type = "";

// Xử lý xóa user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM nguoi_dung WHERE MaNguoiDung = $id")) {
        $msg = "Xóa người dùng thành công!";
        $msg_type = "success";
    }
}

// Xử lý khóa/mở khóa tài khoản
if (isset($_GET['toggle_status'])) {
    $id = intval($_GET['toggle_status']);
    $conn->query("UPDATE nguoi_dung SET VaiTro = IF(VaiTro = 'locked', 'user', 'locked') WHERE MaNguoiDung = $id");
    $msg = "Cập nhật trạng thái thành công!";
    $msg_type = "success";
}

// Tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = "";
if ($search) {
    $search_safe = $conn->real_escape_string($search);
    $where = "WHERE HoTen LIKE '%$search_safe%' OR Email LIKE '%$search_safe%' OR SoDienThoai LIKE '%$search_safe%'";
}

// Lấy danh sách users
$sql = "SELECT * FROM nguoi_dung $where ORDER BY NgayTao DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Người Dùng - Long Hoàn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Quản Lý Người Dùng</h1>
                <a href="user-add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm người dùng
                </a>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>
            
            <div class="table-container">
                <div class="table-header">
                    <form method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Tìm kiếm theo tên, email, số điện thoại..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
                    </form>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['MaNguoiDung']; ?></td>
                                    <td><?php echo htmlspecialchars($row['HoTen']); ?></td>
                                    <td><?php echo htmlspecialchars($row['Email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['SoDienThoai']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $row['VaiTro'] == 'admin' ? 'danger' : ($row['VaiTro'] == 'locked' ? 'secondary' : 'success'); ?>">
                                            <?php echo $row['VaiTro']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['NgayTao'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="user-edit.php?id=<?php echo $row['MaNguoiDung']; ?>" class="btn-icon btn-edit" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?toggle_status=<?php echo $row['MaNguoiDung']; ?>" class="btn-icon btn-warning" title="Khóa/Mở khóa" onclick="return confirm('Bạn có chắc muốn thay đổi trạng thái?')">
                                            <i class="fas fa-<?php echo $row['VaiTro'] == 'locked' ? 'unlock' : 'lock'; ?>"></i>
                                        </a>
                                        <a href="?delete=<?php echo $row['MaNguoiDung']; ?>" class="btn-icon btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Không có dữ liệu</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
