<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$msg = "";
$msg_type = "";

// Thêm đối tượng sử dụng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $ten = trim($_POST['ten']);
    $mota = trim($_POST['mota']);
    
    $stmt = $conn->prepare("INSERT INTO doi_tuong_su_dung (TenDoiTuong, MoTa) VALUES (?, ?)");
    $stmt->bind_param("ss", $ten, $mota);
    
    if ($stmt->execute()) {
        $msg = "Thêm đối tượng sử dụng thành công!";
        $msg_type = "success";
    }
    $stmt->close();
}

// Xóa đối tượng
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM doi_tuong_su_dung WHERE MaDoiTuong = $id")) {
        $msg = "Xóa đối tượng thành công!";
        $msg_type = "success";
    }
}

$result = $conn->query("SELECT * FROM doi_tuong_su_dung ORDER BY MaDoiTuong DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đối Tượng Sử Dụng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1><i class="fas fa-user-tag"></i> Quản Lý Đối Tượng Sử Dụng</h1>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <i class="fas fa-check-circle"></i> <?php echo $msg; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2><i class="fas fa-plus-circle"></i> Thêm Đối Tượng Mới</h2>
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Tên đối tượng:</label>
                        <input type="text" name="ten" placeholder="VD: Người lớn, Trẻ em, Phụ nữ mang thai, Người cao tuổi..." required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-align-left"></i> Mô tả chi tiết:</label>
                        <textarea name="mota" rows="6" placeholder="Nhập mô tả về đối tượng sử dụng, độ tuổi, lưu ý đặc biệt..."></textarea>
                    </div>
                    <button type="submit" name="add" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu đối tượng
                    </button>
                </form>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-list"></i> Danh sách đối tượng sử dụng</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th width="250">Tên đối tượng</th>
                            <th>Mô tả</th>
                            <th width="100">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong>#<?php echo $row['MaDoiTuong']; ?></strong></td>
                                    <td><strong><?php echo htmlspecialchars($row['TenDoiTuong']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['MoTa'] ?? 'Chưa có mô tả'); ?></td>
                                    <td class="action-buttons">
                                        <a href="?delete=<?php echo $row['MaDoiTuong']; ?>" class="btn-icon btn-delete" onclick="return confirm('Bạn có chắc muốn xóa đối tượng này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                Chưa có đối tượng nào
                            </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
