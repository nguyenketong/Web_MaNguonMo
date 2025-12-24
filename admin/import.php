<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header('Location: login.php'); exit(); }

$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

$msg = ""; $msg_type = "";

// Xử lý nhập kho
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ncc = intval($_POST['ncc']);
    $ghi_chu = trim($_POST['ghi_chu']);
    $nguoi_nhap = $_SESSION['user_id'];
    
    // Tạo phiếu nhập
    $stmt = $conn->prepare("INSERT INTO phieu_nhap (MaNCC, GhiChu, NguoiNhap) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $ncc, $ghi_chu, $nguoi_nhap);
    $stmt->execute();
    $ma_phieu = $conn->insert_id;
    $stmt->close();
    
    $tong_tien = 0;
    
    // Thêm chi tiết
    foreach ($_POST['thuoc'] as $index => $ma_thuoc) {
        if (empty($ma_thuoc)) continue;
        
        $so_luong = intval($_POST['so_luong'][$index]);
        $don_gia = floatval($_POST['don_gia'][$index]);
        $thanh_tien = $so_luong * $don_gia;
        $tong_tien += $thanh_tien;
        
        // Thêm chi tiết phiếu nhập
        $stmt = $conn->prepare("INSERT INTO ct_phieu_nhap (MaPhieuNhap, MaThuoc, SoLuong, DonGiaNhap, ThanhTien) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiidd", $ma_phieu, $ma_thuoc, $so_luong, $don_gia, $thanh_tien);
        $stmt->execute();
        $stmt->close();
        
        // Cập nhật tồn kho
        $conn->query("UPDATE thuoc SET SoLuongTon = SoLuongTon + $so_luong WHERE MaThuoc = $ma_thuoc");
    }
    
    // Cập nhật tổng tiền phiếu nhập
    $conn->query("UPDATE phieu_nhap SET TongTien = $tong_tien WHERE MaPhieuNhap = $ma_phieu");
    
    $msg = "Nhập kho thành công! Mã phiếu: #$ma_phieu"; $msg_type = "success";
}

$ncc_list = $conn->query("SELECT * FROM nha_cung_cap WHERE TrangThai = 'active'");
$thuoc_list = $conn->query("SELECT MaThuoc, TenThuoc, GiaBan FROM thuoc ORDER BY TenThuoc");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập Kho</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="dashboard-container">
            <div class="page-header">
                <h1><i class="fas fa-file-import"></i> Nhập Kho</h1>
                <a href="inventory.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
            </div>
            
            <?php if ($msg): ?><div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div><?php endif; ?>

            <div class="form-container" style="max-width: 100%;">
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label><i class="fas fa-truck"></i> Nhà cung cấp *</label>
                            <select name="ncc" required>
                                <option value="">-- Chọn NCC --</option>
                                <?php while ($ncc = $ncc_list->fetch_assoc()): ?>
                                    <option value="<?php echo $ncc['MaNCC']; ?>"><?php echo htmlspecialchars($ncc['TenNCC']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-sticky-note"></i> Ghi chú</label>
                            <input type="text" name="ghi_chu" placeholder="Ghi chú phiếu nhập">
                        </div>
                    </div>

                    <h3 style="margin: 20px 0; color: #1e5631;"><i class="fas fa-list"></i> Chi tiết nhập kho</h3>
                    
                    <div id="items-container">
                        <div class="import-item" style="display: grid; grid-template-columns: 3fr 1fr 1fr 1fr 50px; gap: 10px; margin-bottom: 10px; align-items: end;">
                            <div class="form-group" style="margin: 0;">
                                <label>Thuốc</label>
                                <select name="thuoc[]" required onchange="updatePrice(this)">
                                    <option value="">-- Chọn thuốc --</option>
                                    <?php 
                                    $thuoc_list->data_seek(0);
                                    while ($t = $thuoc_list->fetch_assoc()): ?>
                                        <option value="<?php echo $t['MaThuoc']; ?>" data-price="<?php echo $t['GiaBan']; ?>">
                                            <?php echo htmlspecialchars($t['TenThuoc']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group" style="margin: 0;">
                                <label>Số lượng</label>
                                <input type="number" name="so_luong[]" min="1" value="1" required>
                            </div>
                            <div class="form-group" style="margin: 0;">
                                <label>Đơn giá nhập</label>
                                <input type="number" name="don_gia[]" min="0" step="1000" required>
                            </div>
                            <div class="form-group" style="margin: 0;">
                                <label>Thành tiền</label>
                                <input type="text" class="thanh_tien" readonly style="background: #f5f5f5;">
                            </div>
                            <button type="button" onclick="removeItem(this)" class="btn btn-secondary" style="height: 42px;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <button type="button" onclick="addItem()" class="btn btn-secondary" style="margin: 20px 0;">
                        <i class="fas fa-plus"></i> Thêm dòng
                    </button>

                    <hr style="margin: 20px 0;">
                    <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px;">
                        <i class="fas fa-save"></i> Lưu phiếu nhập
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function addItem() {
            const container = document.getElementById('items-container');
            const firstItem = container.querySelector('.import-item');
            const newItem = firstItem.cloneNode(true);
            newItem.querySelectorAll('input').forEach(input => input.value = input.type === 'number' ? (input.name.includes('so_luong') ? '1' : '') : '');
            newItem.querySelector('select').selectedIndex = 0;
            container.appendChild(newItem);
        }

        function removeItem(btn) {
            const container = document.getElementById('items-container');
            if (container.children.length > 1) {
                btn.closest('.import-item').remove();
            }
        }

        function updatePrice(select) {
            const item = select.closest('.import-item');
            const price = select.options[select.selectedIndex].dataset.price || 0;
            item.querySelector('input[name="don_gia[]"]').value = Math.round(price * 0.7); // Giá nhập = 70% giá bán
            calculateTotal(item);
        }

        document.addEventListener('input', function(e) {
            if (e.target.name === 'so_luong[]' || e.target.name === 'don_gia[]') {
                calculateTotal(e.target.closest('.import-item'));
            }
        });

        function calculateTotal(item) {
            const qty = parseInt(item.querySelector('input[name="so_luong[]"]').value) || 0;
            const price = parseFloat(item.querySelector('input[name="don_gia[]"]').value) || 0;
            item.querySelector('.thanh_tien').value = (qty * price).toLocaleString('vi-VN') + 'đ';
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
