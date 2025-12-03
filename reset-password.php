<?php
session_start();

$msg = "";
$msg_type = "";
$token = $_GET['token'] ?? '';
$valid_token = false;
$user_email = '';

// Kết nối database
$conn = new mysqli('localhost', 'root', '', 'thuoc_db');
$conn->set_charset("utf8mb4");

// Kiểm tra token
if (!empty($token)) {
    $stmt = $conn->prepare("SELECT Email, HoTen, reset_expires FROM nguoi_dung WHERE reset_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_email = $user['Email'];
        
        // Kiểm tra token còn hiệu lực không
        if (strtotime($user['reset_expires']) > time()) {
            $valid_token = true;
        } else {
            $msg = "Link đặt lại mật khẩu đã hết hạn. Vui lòng yêu cầu link mới.";
            $msg_type = "error";
        }
    } else {
        $msg = "Link đặt lại mật khẩu không hợp lệ!";
        $msg_type = "error";
    }
    $stmt->close();
}

// Xử lý đặt lại mật khẩu
if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid_token) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($new_password) || empty($confirm_password)) {
        $msg = "Vui lòng nhập đầy đủ thông tin!";
        $msg_type = "error";
    } elseif (strlen($new_password) < 6) {
        $msg = "Mật khẩu phải có ít nhất 6 ký tự!";
        $msg_type = "error";
    } elseif ($new_password !== $confirm_password) {
        $msg = "Mật khẩu xác nhận không khớp!";
        $msg_type = "error";
    } else {
        // Cập nhật mật khẩu mới (trong thực tế nên hash password)
        $stmt = $conn->prepare("UPDATE nguoi_dung SET MatKhau = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
        $stmt->bind_param("ss", $new_password, $token);
        
        if ($stmt->execute()) {
            $msg = "Đặt lại mật khẩu thành công! Bạn có thể đăng nhập với mật khẩu mới.";
            $msg_type = "success";
            $valid_token = false; // Vô hiệu hóa form
            
            // Chuyển hướng sau 3 giây
            header("refresh:3;url=login.php");
        } else {
            $msg = "Có lỗi xảy ra. Vui lòng thử lại!";
            $msg_type = "error";
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Lại Mật Khẩu - Long Hoàn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-primary: #1e5631;
            --color-hover: #143d22;
            --color-bg: #f4f6f8;
            --border-radius-pill: 50px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { 
            background-color: var(--color-bg); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            padding: 20px;
        }

        .reset-card {
            background: #fff;
            width: 100%; 
            max-width: 480px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .card-header { 
            text-align: center; 
            margin-bottom: 30px; 
        }
        .card-header i {
            font-size: 60px;
            color: var(--color-primary);
            margin-bottom: 15px;
        }
        .card-header h2 { 
            color: var(--color-primary); 
            text-transform: uppercase; 
            font-weight: 800; 
            font-size: 24px;
            margin-bottom: 10px;
        }
        .card-header p { 
            color: #777; 
            font-size: 14px; 
            line-height: 1.6;
        }

        .form-group { 
            margin-bottom: 20px; 
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        .form-input {
            width: 100%; 
            padding: 14px 20px;
            border: 1px solid #ddd; 
            background-color: #fafafa;
            border-radius: var(--border-radius-pill);
            outline: none; 
            transition: 0.3s; 
            font-size: 15px;
        }
        .form-input:focus {
            border-color: var(--color-primary); 
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(30, 86, 49, 0.1);
        }

        .btn-submit {
            width: 100%; 
            padding: 14px;
            background-color: var(--color-primary); 
            color: white;
            font-weight: bold; 
            text-transform: uppercase; 
            border: none;
            border-radius: var(--border-radius-pill); 
            cursor: pointer; 
            margin-top: 10px;
            transition: 0.3s; 
            font-size: 16px;
        }
        .btn-submit:hover { 
            background-color: var(--color-hover); 
            transform: translateY(-2px); 
        }

        .login-link { 
            text-align: center; 
            margin-top: 25px; 
            font-size: 14px; 
        }
        .login-link a { 
            color: var(--color-primary); 
            font-weight: 800; 
            text-decoration: none; 
        }
        .login-link a:hover { 
            text-decoration: underline; 
        }

        .alert-box { 
            padding: 12px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            text-align: center; 
            font-size: 14px; 
            line-height: 1.6;
        }
        .alert-error { 
            background: #fde8e8; 
            color: #c81e1e; 
            border: 1px solid #f8b4b4; 
        }
        .alert-success { 
            background: #def7ec; 
            color: #03543f; 
            border: 1px solid #84e1bc; 
        }

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }
        .strength-bar {
            height: 4px;
            background: #ddd;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }
        .strength-bar-fill {
            height: 100%;
            transition: 0.3s;
            width: 0%;
        }
        .strength-weak { background: #f44336; width: 33%; }
        .strength-medium { background: #ff9800; width: 66%; }
        .strength-strong { background: #4caf50; width: 100%; }
    </style>
</head>
<body>

    <div class="reset-card">
        <div class="card-header">
            <i class="fas fa-key"></i>
            <h2>Đặt Lại Mật Khẩu</h2>
            <p>Nhập mật khẩu mới cho tài khoản của bạn</p>
        </div>

        <?php if ($msg != ""): ?>
            <div class="alert-box <?php echo ($msg_type == 'error') ? 'alert-error' : 'alert-success'; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <?php if ($valid_token): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Mật khẩu mới</label>
                    <input 
                        type="password" 
                        name="new_password" 
                        id="new_password"
                        class="form-input" 
                        placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)" 
                        required
                        minlength="6"
                    >
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-bar-fill" id="strength-bar"></div>
                        </div>
                        <span id="strength-text"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Xác nhận mật khẩu</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        id="confirm_password"
                        class="form-input" 
                        placeholder="Nhập lại mật khẩu mới" 
                        required
                    >
                    <small id="match-text" style="margin-top: 5px; display: block;"></small>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-check"></i> Đặt Lại Mật Khẩu
                </button>
            </form>
        <?php endif; ?>

        <div class="login-link">
            <a href="login.php"><i class="fas fa-arrow-left"></i> Quay lại đăng nhập</a>
        </div>
    </div>

    <script>
        // Kiểm tra độ mạnh mật khẩu
        const passwordInput = document.getElementById('new_password');
        const confirmInput = document.getElementById('confirm_password');
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');
        const matchText = document.getElementById('match-text');

        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 6) strength++;
                if (password.length >= 10) strength++;
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
                if (/\d/.test(password)) strength++;
                if (/[^a-zA-Z\d]/.test(password)) strength++;
                
                strengthBar.className = 'strength-bar-fill';
                if (strength <= 2) {
                    strengthBar.classList.add('strength-weak');
                    strengthText.textContent = 'Yếu';
                    strengthText.style.color = '#f44336';
                } else if (strength <= 3) {
                    strengthBar.classList.add('strength-medium');
                    strengthText.textContent = 'Trung bình';
                    strengthText.style.color = '#ff9800';
                } else {
                    strengthBar.classList.add('strength-strong');
                    strengthText.textContent = 'Mạnh';
                    strengthText.style.color = '#4caf50';
                }
            });
        }

        // Kiểm tra mật khẩu khớp
        if (confirmInput) {
            confirmInput.addEventListener('input', function() {
                if (this.value === '') {
                    matchText.textContent = '';
                } else if (this.value === passwordInput.value) {
                    matchText.textContent = '✓ Mật khẩu khớp';
                    matchText.style.color = '#4caf50';
                } else {
                    matchText.textContent = '✗ Mật khẩu không khớp';
                    matchText.style.color = '#f44336';
                }
            });
        }
    </script>

</body>
</html>
