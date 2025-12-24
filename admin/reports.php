<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

// Lọc theo thời gian
$from_date = $_GET['from'] ?? date('Y-m-01');
$to_date = $_GET['to'] ?? date('Y-m-d');

// Thống kê doanh thu
$revenue = $conn->query("SELECT SUM(TongTien) as total FROM don_hang WHERE TrangThai = 'Hoàn thành' AND DATE(NgayDatHang) BETWEEN '$from_date' AND '$to_date'")->fetch_assoc()['total'] ?? 0;
$orders_count = $conn->query("SELECT COUNT(*) as total FROM don_hang WHERE DATE(NgayDatHang) BETWEEN '$from_date' AND '$to_date'")->fetch_assoc()['total'];
$completed = $conn->query("SELECT COUNT(*) as total FROM don_hang WHERE TrangThai = 'Hoàn thành' AND DATE(NgayDatHang) BETWEEN '$from_date' AND '$to_date'")->fetch_assoc()['total'];
$cancelled = $conn->query("SELECT COUNT(*) as total FROM don_hang WHERE TrangThai = 'Đã hủy' AND DATE(NgayDatHang) BETWEEN '$from_date' AND '$to_date'")->fetch_assoc()['total'];

// Top sản phẩm bán chạy
$top_products = $conn->query("
    SELECT t.TenThuoc, SUM(ct.SoLuong) as total_qty, SUM(ct.ThanhTien) as total_revenue
    FROM chi_tiet_don_hang ct
    JOIN thuoc t ON ct.MaThuoc = t.MaThuoc
    JOIN don_hang dh ON ct.MaDonHang = dh.MaDonHang
    WHERE dh.TrangThai = 'Hoàn thành' AND DATE(dh.NgayDatHang) BETWEEN '$from_date' AND '$to_date'
    GROUP BY ct.MaThuoc
    ORDER BY total_qty DESC
    LIMIT 10
");

// Doanh thu theo ngày
$daily_revenue = $conn->query("
    SELECT DATE(NgayDatHang) as ngay, SUM(TongTien) as doanh_thu, COUNT(*) as so_don
    FROM don_hang
    WHERE TrangThai = 'Hoàn thành' AND DATE(NgayDatHang) BETWEEN '$from_date' AND '$to_date'
    GROUP BY DATE(NgayDatHang)
    ORDER BY ngay DESC
    LIMIT 30
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo Cáo Thống Kê</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .report-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .report-stat { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center; }
        .report-stat i { font-size: 36px; margin-bottom: 15px; }
        .report-stat h3 { font-size: 28px; margin: 10px 0; color: #333; }
        .report-stat p { color: #666; }
        .filter-form { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; gap: 15px; align-items: end; }
        .filter-form .form-group { margin: 0; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="dashboard-container">
            <div class="page-header"><h1><i class="fas fa-chart-bar"></i> Báo Cáo Thống Kê</h1></div>

            <form class="filter-form" method="GET">
                <div class="form-group">
                    <label>Từ ngày</label>
                    <input type="date" name="from" value="<?php echo $from_date; ?>">
                </div>
                <div class="form-group">
                    <label>Đến ngày</label>
                    <input type="date" name="to" value="<?php echo $to_date; ?>">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Lọc</button>
                <a href="reports.php" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
            </form>

            <div class="report-stats">
                <div class="report-stat">
                    <i class="fas fa-money-bill-wave" style="color: #4caf50;"></i>
                    <h3><?php echo number_format($revenue, 0, ',', '.'); ?>đ</h3>
                    <p>Doanh thu</p>
                </div>
                <div class="report-stat">
                    <i class="fas fa-shopping-cart" style="color: #2196f3;"></i>
                    <h3><?php echo $orders_count; ?></h3>
                    <p>Tổng đơn hàng</p>
                </div>
                <div class="report-stat">
                    <i class="fas fa-check-circle" style="color: #4caf50;"></i>
                    <h3><?php echo $completed; ?></h3>
                    <p>Hoàn thành</p>
                </div>
                <div class="report-stat">
                    <i class="fas fa-times-circle" style="color: #f44336;"></i>
                    <h3><?php echo $cancelled; ?></h3>
                    <p>Đã hủy</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div class="table-container">
                    <div class="table-header"><h3><i class="fas fa-trophy"></i> Top sản phẩm bán chạy</h3></div>
                    <table class="data-table">
                        <thead>
                            <tr><th>Sản phẩm</th><th>SL bán</th><th>Doanh thu</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $top_products->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['TenThuoc']); ?></td>
                                <td><strong><?php echo $row['total_qty']; ?></strong></td>
                                <td><?php echo number_format($row['total_revenue'], 0, ',', '.'); ?>đ</td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($top_products->num_rows == 0): ?>
                            <tr><td colspan="3" style="text-align: center; color: #999;">Chưa có dữ liệu</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-container">
                    <div class="table-header"><h3><i class="fas fa-calendar-alt"></i> Doanh thu theo ngày</h3></div>
                    <table class="data-table">
                        <thead>
                            <tr><th>Ngày</th><th>Số đơn</th><th>Doanh thu</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $daily_revenue->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($row['ngay'])); ?></td>
                                <td><?php echo $row['so_don']; ?></td>
                                <td><strong><?php echo number_format($row['doanh_thu'], 0, ',', '.'); ?>đ</strong></td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($daily_revenue->num_rows == 0): ?>
                            <tr><td colspan="3" style="text-align: center; color: #999;">Chưa có dữ liệu</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
