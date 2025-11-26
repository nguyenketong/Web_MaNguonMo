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

// Xử lý Nước SX
if (isset($_POST['add_nuoc'])) {
    $ten = trim($_POST['ten']);
    if (!empty($ten)) {
        $conn->query("INSERT INTO nuoc_san_xuat (TenNuocSX) VALUES ('$ten')");
        $msg = "Thêm nước sản xuất thành công!";
        $msg_type = "success";
    }
}

if (isset($_POST['edit_nuoc'])) {
    $id = intval($_POST['id']);
    $ten = trim($_POST['ten']);
    if (!empty($ten)) {
        $conn->query("UPDATE nuoc_san_xuat SET TenNuocSX='$ten' WHERE MaNuocSX=$id");
        $msg = "Cập nhật thành công!";
        $msg_type = "success";
    }
}

if (isset($_GET['delete_nuoc'])) {
    $id = intval($_GET['delete_nuoc']);
    $conn->query("DELETE FROM nuoc_san_xuat WHERE MaNuocSX=$id");
    $msg = "Xóa thành công!";
    $msg_type = "success";
}

// Xử lý Thương hiệu
if (isset($_POST['add_thuong_hieu'])) {
    $ten = trim($_POST['ten']);
    $diachi = trim($_POST['diachi']);
    $quocgia = trim($_POST['quocgia']);
    if (!empty($ten)) {
        $stmt = $conn->prepare("INSERT INTO thuong_hieu (TenThuongHieu, DiaChi, QuocGia) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $ten, $diachi, $quocgia);
        $stmt->execute();
        $msg = "Thêm thương hiệu thành công!";
        $msg_type = "success";
    }
}

if (isset($_POST['edit_thuong_hieu'])) {
    $id = intval($_POST['id']);
    $ten = trim($_POST['ten']);
    $diachi = trim($_POST['diachi']);
    $quocgia = trim($_POST['quocgia']);
    if (!empty($ten)) {
        $stmt = $conn->prepare("UPDATE thuong_hieu SET TenThuongHieu=?, DiaChi=?, QuocGia=? WHERE MaThuongHieu=?");
        $stmt->bind_param("sssi", $ten, $diachi, $quocgia, $id);
        $stmt->execute();
        $msg = "Cập nhật thành công!";
        $msg_type = "success";
    }
}

if (isset($_GET['delete_thuong_hieu'])) {
    $id = intval($_GET['delete_thuong_hieu']);
    $conn->query("DELETE FROM thuong_hieu WHERE MaThuongHieu=$id");
    $msg = "Xóa thành công!";
    $msg_type = "success";
}

$nuoc_sx = $conn->query("SELECT * FROM nuoc_san_xuat ORDER BY TenNuocSX");
$thuong_hieu = $conn->query("SELECT * FROM thuong_hieu ORDER BY TenThuongHieu");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nước SX & Thương Hiệu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <!-- Nước sản xuất -->
            <div class="page-header">
                <h1>Nước Sản Xuất</h1>
                <button onclick="showModal('addNuocModal')" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm nước SX
                </button>
            </div>
            
            <div class="table-container" style="margin-bottom: 40px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="100">ID</th>
                            <th>Tên nước sản xuất</th>
                            <th width="150">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $nuoc_sx->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['MaNuocSX']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['TenNuocSX']); ?></strong></td>
                                <td class="action-buttons">
                                    <button onclick='editNuoc(<?php echo json_encode($row); ?>)' class="btn-icon btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?delete_nuoc=<?php echo $row['MaNuocSX']; ?>" class="btn-icon btn-delete" onclick="return confirm('Xóa?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Thương hiệu -->
            <div class="page-header">
                <h1>Thương Hiệu</h1>
                <button onclick="showModal('addThuongHieuModal')" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm thương hiệu
                </button>
            </div>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th>Tên thương hiệu</th>
                            <th>Địa chỉ</th>
                            <th>Quốc gia</th>
                            <th width="150">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $thuong_hieu->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['MaThuongHieu']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['TenThuongHieu']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['DiaChi']); ?></td>
                                <td><?php echo htmlspecialchars($row['QuocGia']); ?></td>
                                <td class="action-buttons">
                                    <button onclick='editThuongHieu(<?php echo json_encode($row); ?>)' class="btn-icon btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?delete_thuong_hieu=<?php echo $row['MaThuongHieu']; ?>" class="btn-icon btn-delete" onclick="return confirm('Xóa?')">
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
    
    <!-- Modals -->
    <div id="addNuocModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addNuocModal')">&times;</span>
            <h2>Thêm Nước Sản Xuất</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Tên nước sản xuất *</label>
                    <input type="text" name="ten" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="add_nuoc" class="btn btn-primary">Lưu</button>
                    <button type="button" onclick="closeModal('addNuocModal')" class="btn btn-secondary">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="editNuocModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editNuocModal')">&times;</span>
            <h2>Sửa Nước Sản Xuất</h2>
            <form method="POST">
                <input type="hidden" name="id" id="edit_nuoc_id">
                <div class="form-group">
                    <label>Tên nước sản xuất *</label>
                    <input type="text" name="ten" id="edit_nuoc_ten" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="edit_nuoc" class="btn btn-primary">Cập nhật</button>
                    <button type="button" onclick="closeModal('editNuocModal')" class="btn btn-secondary">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="addThuongHieuModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addThuongHieuModal')">&times;</span>
            <h2>Thêm Thương Hiệu</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Tên thương hiệu *</label>
                    <input type="text" name="ten" required>
                </div>
                <div class="form-group">
                    <label>Địa chỉ</label>
                    <input type="text" name="diachi">
                </div>
                <div class="form-group">
                    <label>Quốc gia</label>
                    <input type="text" name="quocgia">
                </div>
                <div class="form-actions">
                    <button type="submit" name="add_thuong_hieu" class="btn btn-primary">Lưu</button>
                    <button type="button" onclick="closeModal('addThuongHieuModal')" class="btn btn-secondary">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="editThuongHieuModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editThuongHieuModal')">&times;</span>
            <h2>Sửa Thương Hiệu</h2>
            <form method="POST">
                <input type="hidden" name="id" id="edit_th_id">
                <div class="form-group">
                    <label>Tên thương hiệu *</label>
                    <input type="text" name="ten" id="edit_th_ten" required>
                </div>
                <div class="form-group">
                    <label>Địa chỉ</label>
                    <input type="text" name="diachi" id="edit_th_diachi">
                </div>
                <div class="form-group">
                    <label>Quốc gia</label>
                    <input type="text" name="quocgia" id="edit_th_quocgia">
                </div>
                <div class="form-actions">
                    <button type="submit" name="edit_thuong_hieu" class="btn btn-primary">Cập nhật</button>
                    <button type="button" onclick="closeModal('editThuongHieuModal')" class="btn btn-secondary">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    
    <style>
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 5% auto; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: #000; }
        .modal-content h2 { margin-bottom: 20px; color: #1e5631; }
        .modal-content .form-group { margin-bottom: 15px; }
        .modal-content label { display: block; margin-bottom: 5px; font-weight: 600; }
        .modal-content input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
    
    <script>
        function showModal(id) { document.getElementById(id).style.display = 'block'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        
        function editNuoc(data) {
            document.getElementById('edit_nuoc_id').value = data.MaNuocSX;
            document.getElementById('edit_nuoc_ten').value = data.TenNuocSX;
            showModal('editNuocModal');
        }
        
        function editThuongHieu(data) {
            document.getElementById('edit_th_id').value = data.MaThuongHieu;
            document.getElementById('edit_th_ten').value = data.TenThuongHieu;
            document.getElementById('edit_th_diachi').value = data.DiaChi || '';
            document.getElementById('edit_th_quocgia').value = data.QuocGia || '';
            showModal('editThuongHieuModal');
        }
        
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
