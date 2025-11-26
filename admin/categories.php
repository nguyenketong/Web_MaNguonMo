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

// Thêm nhóm thuốc
if (isset($_POST['add'])) {
    $ten = trim($_POST['ten']);
    $mota = trim($_POST['mota']);
    
    if (!empty($ten)) {
        $stmt = $conn->prepare("INSERT INTO nhom_thuoc (TenNhomThuoc, MoTa) VALUES (?, ?)");
        $stmt->bind_param("ss", $ten, $mota);
        if ($stmt->execute()) {
            $msg = "Thêm nhóm thuốc thành công!";
            $msg_type = "success";
        }
    }
}

// Sửa nhóm thuốc
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $ten = trim($_POST['ten']);
    $mota = trim($_POST['mota']);
    
    if (!empty($ten)) {
        $stmt = $conn->prepare("UPDATE nhom_thuoc SET TenNhomThuoc=?, MoTa=? WHERE MaNhomThuoc=?");
        $stmt->bind_param("ssi", $ten, $mota, $id);
        if ($stmt->execute()) {
            $msg = "Cập nhật thành công!";
            $msg_type = "success";
        }
    }
}

// Xóa nhóm thuốc
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM nhom_thuoc WHERE MaNhomThuoc = $id")) {
        $msg = "Xóa thành công!";
        $msg_type = "success";
    }
}

$result = $conn->query("SELECT * FROM nhom_thuoc ORDER BY TenNhomThuoc");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Nhóm Thuốc</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="dashboard-container">
            <div class="page-header">
                <h1>Quản Lý Nhóm Thuốc</h1>
                <button onclick="showAddModal()" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm nhóm thuốc
                </button>
            </div>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên nhóm thuốc</th>
                            <th>Mô tả</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['MaNhomThuoc']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['TenNhomThuoc']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['MoTa']); ?></td>
                                    <td class="action-buttons">
                                        <button onclick='showEditModal(<?php echo json_encode($row); ?>)' class="btn-icon btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?delete=<?php echo $row['MaNhomThuoc']; ?>" class="btn-icon btn-delete" onclick="return confirm('Xóa nhóm thuốc này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align: center;">Chưa có dữ liệu</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal Thêm -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addModal')">&times;</span>
            <h2>Thêm Nhóm Thuốc</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Tên nhóm thuốc *</label>
                    <input type="text" name="ten" required>
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="mota" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" name="add" class="btn btn-primary">Lưu</button>
                    <button type="button" onclick="closeModal('addModal')" class="btn btn-secondary">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal Sửa -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editModal')">&times;</span>
            <h2>Sửa Nhóm Thuốc</h2>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Tên nhóm thuốc *</label>
                    <input type="text" name="ten" id="edit_ten" required>
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="mota" id="edit_mota" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" name="edit" class="btn btn-primary">Cập nhật</button>
                    <button type="button" onclick="closeModal('editModal')" class="btn btn-secondary">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover { color: #000; }
        .modal-content h2 { margin-bottom: 20px; color: #1e5631; }
        .modal-content .form-group { margin-bottom: 15px; }
        .modal-content label { display: block; margin-bottom: 5px; font-weight: 600; }
        .modal-content input, .modal-content textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
    
    <script>
        function showAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }
        
        function showEditModal(data) {
            document.getElementById('edit_id').value = data.MaNhomThuoc;
            document.getElementById('edit_ten').value = data.TenNhomThuoc;
            document.getElementById('edit_mota').value = data.MoTa || '';
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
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
