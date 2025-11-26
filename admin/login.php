<?php
session_start();

// Nếu đã đăng nhập, chuyển đến dashboard
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

$msg = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $msg = "Vui lòng nhập email và mật khẩu!";
        $msg_type = "error";
    } else {
        $conn = new mysqli('localhost', 'root', '', 'thuoc_db');
        
        if ($conn->connect_error) {
            $msg = "Lỗi kết nối database!";
            $msg_type = "error";
        } else {
            $conn->set_charset("utf8mb4");
            
            // Kiểm tra admin trong database
            $check_sql = "SELECT * FROM nguoi_dung WHERE Email = ? AND MatKhau = ? AND VaiTro = 'admin'";
            $stmt = $conn->prepare($check_sql);
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['MaNguoiDung'];
                $_SESSION['user_name'] = $user['HoTen'];
                $_SESSION['user_email'] = $user['Email'];
                $_SESSION['login_method'] = 'normal';
                
                header("Location: index.php");
                exit();
            } else {
                $msg = "Email hoặc mật khẩu không đúng, hoặc bạn không có quyền admin!";
                $msg_type = "error";
            }
            
            $stmt->close();
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Admin - Long Hoàn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1e5631 0%, #143d22 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .card-header i {
            font-size: 60px;
            color: #1e5631;
            margin-bottom: 15px;
        }
        
        .card-header h2 {
            color: #1e5631;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .card-header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 20px;
            border: 1px solid #ddd;
            border-radius: 50px;
            outline: none;
            font-size: 15px;
            transition: 0.3s;
        }
        
        .form-input:focus {
            border-color: #1e5631;
            box-shadow: 0 0 0 4px rgba(30, 86, 49, 0.1);
        }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #1e5631;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }
        
        .btn-submit:hover {
            background: #143d22;
            transform: translateY(-2px);
        }
        
        .alert-box {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .alert-error {
            background: #fde8e8;
            color: #c81e1e;
            border: 1px solid #f8b4b4;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #1e5631;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="card-header">
            <i class="fas fa-user-shield"></i>
            <h2>Đăng Nhập Admin</h2>
            <p>Trang quản trị hệ thống Long Hoàn</p>
        </div>
        
        <?php if ($msg): ?>
            <div class="alert-box alert-<?php echo $msg_type; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <input type="email" name="username" class="form-input" placeholder="Email Admin" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Mật khẩu" required>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt"></i> Đăng Nhập
            </button>
        </form>
        
        <div class="back-link">
            <a href="../index.php">
                <i class="fas fa-arrow-left"></i> Về trang chủ
            </a>
        </div>
    </div>
</body>
</html>
