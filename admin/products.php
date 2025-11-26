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

// Xóa thuốc
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM thuoc WHERE MaThuoc = $id")) {
        $msg = "Xóa thuốc thành công!";
        $msg_type = "success";
    }
}

// Tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = "";
if ($search) {
    $search_safe = $conn->real_escape_string($search);
    $where = "WHERE TenThuoc LIKE '%$search_safe%'";
}

$sql = "SELECT t.*, nt.TenNhomThuoc FROM thuoc t 
        LEFT JOIN nhom_thuoc nt ON t.MaNhomThuoc = nt.MaNhomThuoc 
        $where ORDER BY t.MaThuoc DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Thuốc</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Quản Lý Thuốc</h1>
                <a href="product-add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm thuốc
                </a>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <div class="table-container">
                <div class="table-header">
                    <form method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Tìm kiếm thuốc..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
                    </form>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên thuốc</th>
                            <th>Nhóm thuốc</th>
                            <th>Giá bán</th>
                            <th>Đơn vị</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['MaThuoc']; ?></td>
                                    <td><?php echo htmlspecialchars($row['TenThuoc']); ?></td>
                                    <td><?php echo htmlspecialchars($row['TenNhomThuoc'] ?? 'N/A'); ?></td>
                                    <td><?php echo number_format($row['GiaBan'], 0, ',', '.'); ?>đ</td>
                                    <td><?php echo htmlspecialchars($row['DonViTinh']); ?></td>
                                    <td class="action-buttons">
                                        <a href="product-edit.php?id=<?php echo $row['MaThuoc']; ?>" class="btn-icon btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $row['MaThuoc']; ?>" class="btn-icon btn-delete" onclick="return confirm('Xóa thuốc này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">Không có dữ liệu</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
