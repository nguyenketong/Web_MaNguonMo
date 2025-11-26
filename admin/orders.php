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

// Cập nhật trạng thái đơn hàng
if (isset($_GET['update_status'])) {
    $id = intval($_GET['update_status']);
    $status = $_GET['status'];
    $conn->query("UPDATE don_hang SET TrangThai = '$status' WHERE MaDonHang = $id");
    $msg = "Cập nhật trạng thái thành công!";
    $msg_type = "success";
}

// Lấy danh sách đơn hàng
$sql = "SELECT dh.*, nd.HoTen, nd.Email, nd.SoDienThoai 
        FROM don_hang dh 
        LEFT JOIN nguoi_dung nd ON dh.MaNguoiDung = nd.MaNguoiDung 
        ORDER BY dh.NgayDatHang DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đơn Hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Quản Lý Đơn Hàng</h1>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã ĐH</th>
                            <th>Khách hàng</th>
                            <th>Số điện thoại</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['MaDonHang']; ?></td>
                                    <td><?php echo htmlspecialchars($row['HoTen']); ?></td>
                                    <td><?php echo htmlspecialchars($row['SoDienThoai']); ?></td>
                                    <td><?php echo number_format($row['TongTien'], 0, ',', '.'); ?>đ</td>
                                    <td>
                                        <select onchange="updateStatus(<?php echo $row['MaDonHang']; ?>, this.value)" style="padding: 5px; border-radius: 5px;">
                                            <option value="Chờ xử lý" <?php echo $row['TrangThai'] == 'Chờ xử lý' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                            <option value="Đang giao" <?php echo $row['TrangThai'] == 'Đang giao' ? 'selected' : ''; ?>>Đang giao</option>
                                            <option value="Hoàn thành" <?php echo $row['TrangThai'] == 'Hoàn thành' ? 'selected' : ''; ?>>Hoàn thành</option>
                                            <option value="Đã hủy" <?php echo $row['TrangThai'] == 'Đã hủy' ? 'selected' : ''; ?>>Đã hủy</option>
                                        </select>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['NgayDatHang'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="order-detail.php?id=<?php echo $row['MaDonHang']; ?>" class="btn-icon btn-edit">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center;">Chưa có đơn hàng nào</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        function updateStatus(id, status) {
            if (confirm('Cập nhật trạng thái đơn hàng?')) {
                window.location.href = '?update_status=' + id + '&status=' + status;
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
