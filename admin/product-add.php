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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = trim($_POST['ten']);
    $nhom = intval($_POST['nhom']);
    $nuoc_sx = !empty($_POST['nuoc_sx']) ? intval($_POST['nuoc_sx']) : null;
    $thuong_hieu = !empty($_POST['thuong_hieu']) ? intval($_POST['thuong_hieu']) : null;
    $gia = floatval($_POST['gia']);
    $donvi = trim($_POST['donvi']);
    $mota = trim($_POST['mota']);
    
    // Xử lý upload hình ảnh
    $hinh_anh = null;
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
        $target_dir = "../uploads/products/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = strtolower(pathinfo($_FILES["hinh_anh"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_extension, $allowed)) {
            $hinh_anh = "uploads/products/" . time() . "_" . basename($_FILES["hinh_anh"]["name"]);
            move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], "../" . $hinh_anh);
        }
    }
    
    if (empty($ten) || $nhom == 0) {
        $msg = "Vui lòng nhập tên thuốc và chọn nhóm thuốc!";
        $msg_type = "error";
    } else {
        $sql = "INSERT INTO thuoc (TenThuoc, MaNhomThuoc, MaNuocSX, MaThuongHieu, GiaBan, DonViTinh, MoTa, HinhAnh) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiidsss", $ten, $nhom, $nuoc_sx, $thuong_hieu, $gia, $donvi, $mota, $hinh_anh);
        
        if ($stmt->execute()) {
            $ma_thuoc = $conn->insert_id;
            
            // Thêm thành phần
            if (!empty($_POST['thanh_phan'])) {
                foreach ($_POST['thanh_phan'] as $index => $ma_tp) {
                    if (!empty($ma_tp) && $ma_tp != '0') {
                        $ham_luong = $conn->real_escape_string($_POST['ham_luong'][$index] ?? '');
                        $note = $conn->real_escape_string($_POST['note_tp'][$index] ?? '');
                        $conn->query("INSERT INTO ct_thanh_phan (MaThuoc, MaThanhPhan, HamLuong, Note) VALUES ($ma_thuoc, $ma_tp, '$ham_luong', '$note')");
                    }
                }
            }
            
            // Thêm đối tượng sử dụng
            if (!empty($_POST['doi_tuong'])) {
                foreach ($_POST['doi_tuong'] as $ma_dt) {
                    if (!empty($ma_dt)) {
                        $conn->query("INSERT INTO ct_doi_tuong (MaThuoc, MaDoiTuong) VALUES ($ma_thuoc, $ma_dt)");
                    }
                }
            }
            
            // Thêm tác dụng phụ
            if (!empty($_POST['tac_dung_phu'])) {
                foreach ($_POST['tac_dung_phu'] as $index => $ma_tdp) {
                    if (!empty($ma_tdp) && $ma_tdp != '0') {
                        $do_tuong_phu = $conn->real_escape_string($_POST['do_tuong_phu'][$index] ?? '');
                        $conn->query("INSERT INTO ct_tac_dung_phu (MaThuoc, MaTacDungPhu, DoTuongPhuThuoc) VALUES ($ma_thuoc, $ma_tdp, '$do_tuong_phu')");
                    }
                }
            }
            
            $msg = "Thêm thuốc thành công!";
            $msg_type = "success";
            header("refresh:1;url=products.php");
        } else {
            $msg = "Có lỗi xảy ra: " . $stmt->error;
            $msg_type = "error";
        }
    }
}

// Lấy dữ liệu cho dropdown
$nhom_thuoc = $conn->query("SELECT * FROM nhom_thuoc ORDER BY TenNhomThuoc");
$nuoc_sx = $conn->query("SELECT * FROM nuoc_san_xuat ORDER BY TenNuocSX");
$thuong_hieu = $conn->query("SELECT * FROM thuong_hieu ORDER BY TenThuongHieu");
$thanh_phan = $conn->query("SELECT * FROM thanh_phan ORDER BY TenThanhPhan");
$doi_tuong = $conn->query("SELECT * FROM doi_tuong_su_dung ORDER BY TenDoiTuong");
$tac_dung_phu = $conn->query("SELECT * FROM tac_dung_phu ORDER BY TenTacDungPhu");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Thuốc</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Thêm Thuốc Mới</h1>
                <a href="products.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <div class="form-container" style="max-width: 800px;">
                <form method="POST" enctype="multipart/form-data">
                    <h3 style="margin-bottom: 20px; color: #1e5631;">Thông tin cơ bản</h3>
                    
                    <div class="form-group">
                        <label>Tên thuốc *</label>
                        <input type="text" name="ten" required placeholder="Ví dụ: Paracetamol 500mg">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Nhóm thuốc *</label>
                            <select name="nhom" required>
                                <option value="0">-- Chọn nhóm thuốc --</option>
                                <?php while ($nt = $nhom_thuoc->fetch_assoc()): ?>
                                    <option value="<?php echo $nt['MaNhomThuoc']; ?>">
                                        <?php echo htmlspecialchars($nt['TenNhomThuoc']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Nước sản xuất</label>
                            <select name="nuoc_sx">
                                <option value="">-- Chọn nước SX --</option>
                                <?php while ($nsx = $nuoc_sx->fetch_assoc()): ?>
                                    <option value="<?php echo $nsx['MaNuocSX']; ?>">
                                        <?php echo htmlspecialchars($nsx['TenNuocSX']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Thương hiệu</label>
                            <select name="thuong_hieu">
                                <option value="">-- Chọn thương hiệu --</option>
                                <?php while ($th = $thuong_hieu->fetch_assoc()): ?>
                                    <option value="<?php echo $th['MaThuongHieu']; ?>">
                                        <?php echo htmlspecialchars($th['TenThuongHieu']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Giá bán (VNĐ)</label>
                            <input type="number" name="gia" step="0.01" placeholder="0">
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Đơn vị tính</label>
                            <input type="text" name="donvi" placeholder="Viên, Hộp, Chai, Tuýp...">
                        </div>
                        
                        <div class="form-group">
                            <label>Hình ảnh</label>
                            <input type="file" name="hinh_anh" accept="image/*">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea name="mota" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" placeholder="Mô tả chi tiết về thuốc..."></textarea>
                    </div>
                    
                    <hr style="margin: 30px 0;">
                    <h3 style="margin-bottom: 20px; color: #1e5631;">Thành phần</h3>
                    
                    <div id="thanh-phan-container">
                        <div class="thanh-phan-item" style="display: grid; grid-template-columns: 2fr 1fr 2fr 40px; gap: 10px; margin-bottom: 10px;">
                            <select name="thanh_phan[]" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="0">-- Chọn thành phần --</option>
                                <?php 
                                $thanh_phan->data_seek(0);
                                while ($tp = $thanh_phan->fetch_assoc()): ?>
                                    <option value="<?php echo $tp['MaThanhPhan']; ?>">
                                        <?php echo htmlspecialchars($tp['TenThanhPhan']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="text" name="ham_luong[]" placeholder="Hàm lượng" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                            <input type="text" name="note_tp[]" placeholder="Ghi chú" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                            <button type="button" onclick="removeThanhPhan(this)" style="background: #f44336; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="addThanhPhan()" class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-plus"></i> Thêm thành phần
                    </button>
                    
                    <hr style="margin: 30px 0;">
                    <h3 style="margin-bottom: 20px; color: #1e5631;">Đối tượng sử dụng</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                        <?php while ($dt = $doi_tuong->fetch_assoc()): ?>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="doi_tuong[]" value="<?php echo $dt['MaDoiTuong']; ?>">
                                <span><?php echo htmlspecialchars($dt['TenDoiTuong']); ?></span>
                            </label>
                        <?php endwhile; ?>
                    </div>
                    
                    <hr style="margin: 30px 0;">
                    <h3 style="margin-bottom: 20px; color: #1e5631;">Tác dụng phụ</h3>
                    
                    <div id="tac-dung-phu-container">
                        <div class="tac-dung-phu-item" style="display: grid; grid-template-columns: 2fr 1fr 40px; gap: 10px; margin-bottom: 10px;">
                            <select name="tac_dung_phu[]" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="0">-- Chọn tác dụng phụ --</option>
                                <?php while ($tdp = $tac_dung_phu->fetch_assoc()): ?>
                                    <option value="<?php echo $tdp['MaTacDungPhu']; ?>">
                                        <?php echo htmlspecialchars($tdp['TenTacDungPhu']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="text" name="do_tuong_phu[]" placeholder="Mức độ (Nhẹ/Vừa/Nặng)" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                            <button type="button" onclick="removeTacDungPhu(this)" style="background: #f44336; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="addTacDungPhu()" class="btn btn-secondary" style="margin-top: 10px;">
                        <i class="fas fa-plus"></i> Thêm tác dụng phụ
                    </button>
                    
                    <div class="form-actions" style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lưu thuốc
                        </button>
                        <a href="products.php" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function addThanhPhan() {
            const container = document.getElementById('thanh-phan-container');
            const firstItem = container.querySelector('.thanh-phan-item');
            const newItem = firstItem.cloneNode(true);
            newItem.querySelectorAll('input').forEach(input => input.value = '');
            newItem.querySelector('select').selectedIndex = 0;
            container.appendChild(newItem);
        }
        
        function removeThanhPhan(btn) {
            const container = document.getElementById('thanh-phan-container');
            if (container.children.length > 1) {
                btn.closest('.thanh-phan-item').remove();
            }
        }
        
        function addTacDungPhu() {
            const container = document.getElementById('tac-dung-phu-container');
            const firstItem = container.querySelector('.tac-dung-phu-item');
            const newItem = firstItem.cloneNode(true);
            newItem.querySelectorAll('input').forEach(input => input.value = '');
            newItem.querySelector('select').selectedIndex = 0;
            container.appendChild(newItem);
        }
        
        function removeTacDungPhu(btn) {
            const container = document.getElementById('tac-dung-phu-container');
            if (container.children.length > 1) {
                btn.closest('.tac-dung-phu-item').remove();
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
