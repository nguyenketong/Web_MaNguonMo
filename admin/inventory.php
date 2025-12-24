<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

// Lấy danh sách thuốc với tồn kho
$sql = "SELECT t.*, nt.TenNhomThuoc, th.TenThuongHieu 
        FROM thuoc t 
        LEFT JOIN nhom_thuoc nt ON t.MaNhomThuoc = nt.MaNhomThuoc
        LEFT JOIN thuong_hieu th ON t.MaThuongHieu = th.MaThuongHieu
        ORDER BY t.SoLuongTon ASC";
$result = $conn->query($sql);

// Thống kê
$total_products = $conn->query("SELECT COUNT(*) as total FROM thuoc")->fetch_assoc()['total'];
$low_stock = $conn->query("SELECT COUNT(*) as total FROM thuoc WHERE SoLuongTon < 20")->fetch_assoc()['total'];
$out_of_stock = $conn->query("SELECT COUNT(*) as total FROM thuoc WHERE SoLuongTon = 0")->fetch_assoc()['total'];
$total_value = $conn->query("SELECT SUM(GiaBan * SoLuongTon) as total FROM thuoc")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Tồn Kho</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .inventory-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .inv-stat { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center; }
        .inv-stat i { font-size: 32px; margin-bottom: 10px; }
        .inv-stat h3 { font-size: 28px; margin: 10px 0; }
        .inv-stat p { color: #666; font-size: 14px; }
        .stock-low { background: #fff3e0; color: #e65100; }
        .stock-out { background: #ffebee; color: #c62828; }
        .stock-ok { background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="dashboard-container">
            <div class="page-header">
                <h1><i class="fas fa-warehouse"></i> Quản Lý Tồn Kho</h1>
                <a href="import.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nhập kho</a>
            </div>

            <div class="inventory-stats">
                <div class="inv-stat">
                    <i class="fas fa-pills" style="color: #1976d2;"></i>
                    <h3><?php echo $total_products; ?></h3>
                    <p>Tổng sản phẩm</p>
                </div>
                <div class="inv-stat stock-low">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3><?php echo $low_stock; ?></h3>
                    <p>Sắp hết hàng (&lt;20)</p>
                </div>
                <div class="inv-stat stock-out">
                    <i class="fas fa-times-circle"></i>
                    <h3><?php echo $out_of_stock; ?></h3>
                    <p>Hết hàng</p>
                </div>
                <div class="inv-stat stock-ok">
                    <i class="fas fa-money-bill-wave"></i>
                    <h3><?php echo number_format($total_value, 0, ',', '.'); ?>đ</h3>
                    <p>Giá trị tồn kho</p>
                </div>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-list"></i> Danh sách tồn kho</h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên thuốc</th>
                            <th>Nhóm</th>
                            <th>Thương hiệu</th>
                            <th>Giá bán</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                            <th>Giá trị</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): 
                            $stock = $row['SoLuongTon'] ?? 0;
                            $value = $row['GiaBan'] * $stock;
                            if ($stock == 0) { $status = 'Hết hàng'; $class = 'badge-danger'; }
                            elseif ($stock < 20) { $status = 'Sắp hết'; $class = 'badge-warning'; }
                            else { $status = 'Còn hàng'; $class = 'badge-success'; }
                        ?>
                        <tr>
                            <td>#<?php echo $row['MaThuoc']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['TenThuoc']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['TenNhomThuoc'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['TenThuongHieu'] ?? '-'); ?></td>
                            <td><?php echo number_format($row['GiaBan'], 0, ',', '.'); ?>đ</td>
                            <td><strong><?php echo $stock; ?></strong></td>
                            <td><span class="badge <?php echo $class; ?>"><?php echo $status; ?></span></td>
                            <td><?php echo number_format($value, 0, ',', '.'); ?>đ</td>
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
