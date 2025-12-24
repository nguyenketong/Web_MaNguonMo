<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$msg = ""; $msg_type = "";

// Thêm khuyến mãi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $ten = trim($_POST['ten']);
    $mota = trim($_POST['mota']);
    $loai = $_POST['loai'];
    $gia_tri = floatval($_POST['gia_tri']);
    $ngay_bd = $_POST['ngay_bd'];
    $ngay_kt = $_POST['ngay_kt'];
    $dieu_kien = floatval($_POST['dieu_kien']);
    $ma_code = strtoupper(trim($_POST['ma_code']));
    
    $stmt = $conn->prepare("INSERT INTO khuyen_mai (TenKM, MoTa, LoaiKM, GiaTri, NgayBatDau, NgayKetThuc, DieuKienApDung, MaCode) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdssds", $ten, $mota, $loai, $gia_tri, $ngay_bd, $ngay_kt, $dieu_kien, $ma_code);
    if ($stmt->execute()) { $msg = "Thêm khuyến mãi thành công!"; $msg_type = "success"; }
    else { $msg = "Lỗi: Mã code đã tồn tại!"; $msg_type = "error"; }
    $stmt->close();
}

// Xóa
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("UPDATE khuyen_mai SET TrangThai = 'inactive' WHERE MaKM = $id");
    $msg = "Đã xóa khuyến mãi!"; $msg_type = "success";
}

$result = $conn->query("SELECT * FROM khuyen_mai WHERE TrangThai = 'active' ORDER BY NgayKetThuc DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Khuyến Mãi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="dashboard-container">
            <div class="page-header"><h1><i class="fas fa-tags"></i> Quản Lý Khuyến Mãi</h1></div>
            
            <?php if ($msg): ?><div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div><?php endif; ?>

            <div class="form-container">
                <h2><i class="fas fa-plus-circle"></i> Thêm Khuyến Mãi</h2>
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Tên khuyến mãi *</label>
                            <input type="text" name="ten" required placeholder="VD: Giảm 10% đơn hàng đầu tiên">
                        </div>
                        <div class="form-group">
                            <label>Mã code *</label>
                            <input type="text" name="ma_code" required placeholder="VD: SALE10" style="text-transform: uppercase;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea name="mota" rows="2" placeholder="Mô tả chi tiết khuyến mãi"></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Loại giảm giá</label>
                            <select name="loai">
                                <option value="percent">Giảm %</option>
                                <option value="fixed">Giảm tiền cố định</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Giá trị *</label>
                            <input type="number" name="gia_tri" required placeholder="10 hoặc 50000">
                        </div>
                        <div class="form-group">
                            <label>Ngày bắt đầu *</label>
                            <input type="date" name="ngay_bd" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Ngày kết thúc *</label>
                            <input type="date" name="ngay_kt" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Điều kiện áp dụng (đơn tối thiểu)</label>
                        <input type="number" name="dieu_kien" value="0" placeholder="0 = không giới hạn">
                    </div>
                    <button type="submit" name="add" class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
                </form>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã code</th>
                            <th>Tên KM</th>
                            <th>Giảm giá</th>
                            <th>Thời gian</th>
                            <th>Điều kiện</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): 
                            $now = date('Y-m-d');
                            $status = ($now >= $row['NgayBatDau'] && $now <= $row['NgayKetThuc']) ? 'Đang chạy' : (($now < $row['NgayBatDau']) ? 'Chưa bắt đầu' : 'Hết hạn');
                            $class = $status == 'Đang chạy' ? 'badge-success' : ($status == 'Chưa bắt đầu' ? 'badge-secondary' : 'badge-danger');
                        ?>
                        <tr>
                            <td><strong style="color: #1e5631;"><?php echo $row['MaCode']; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['TenKM']); ?></td>
                            <td>
                                <?php echo $row['LoaiKM'] == 'percent' ? $row['GiaTri'] . '%' : number_format($row['GiaTri'], 0, ',', '.') . 'đ'; ?>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($row['NgayBatDau'])); ?> - <?php echo date('d/m/Y', strtotime($row['NgayKetThuc'])); ?></td>
                            <td><?php echo $row['DieuKienApDung'] > 0 ? 'Đơn từ ' . number_format($row['DieuKienApDung'], 0, ',', '.') . 'đ' : 'Không'; ?></td>
                            <td><span class="badge <?php echo $class; ?>"><?php echo $status; ?></span></td>
                            <td>
                                <a href="?delete=<?php echo $row['MaKM']; ?>" class="btn-icon btn-delete" onclick="return confirm('Xóa?')">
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
