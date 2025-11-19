<?php
session_start();
require_once 'google-config.php';

/**
 * FILE XỬ LÝ CALLBACK TỪ GOOGLE
 * Google sẽ redirect về đây sau khi user đăng nhập
 */

// Kiểm tra có mã authorization code không
if (!isset($_GET['code'])) {
    die('Lỗi: Không nhận được mã xác thực từ Google');
}

$auth_code = $_GET['code'];

// Bước 1: Đổi authorization code lấy access token
$token_url = 'https://oauth2.googleapis.com/token';
$token_data = [
    'code' => $auth_code,
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$token_info = json_decode($response, true);

if (!isset($token_info['access_token'])) {
    die('Lỗi: Không lấy được access token từ Google');
}

$access_token = $token_info['access_token'];

// Bước 2: Dùng access token để lấy thông tin user
$user_info_url = 'https://www.googleapis.com/oauth2/v2/userinfo?access_token=' . $access_token;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $user_info_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$user_data = curl_exec($ch);
curl_close($ch);

$user = json_decode($user_data, true);

if (!isset($user['email'])) {
    die('Lỗi: Không lấy được thông tin người dùng từ Google');
}

// Bước 3: Kết nối database và lưu user
$conn = new mysqli('localhost', 'root', '', 'thuoc_db');

if ($conn->connect_error) {
    die('Lỗi kết nối database: ' . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$email = $user['email'];
$name = $user['name'];
$google_id = $user['id'];
$avatar = $user['picture'] ?? '';

// Kiểm tra xem bảng có cột google_id không
$check_column = $conn->query("SHOW COLUMNS FROM nguoi_dung LIKE 'google_id'");
$has_google_id_column = ($check_column->num_rows > 0);

// Kiểm tra user đã tồn tại chưa (theo email hoặc google_id)
if ($has_google_id_column) {
    $check_sql = "SELECT * FROM nguoi_dung WHERE Email = ? OR google_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ss", $email, $google_id);
} else {
    $check_sql = "SELECT * FROM nguoi_dung WHERE Email = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $email);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User đã tồn tại, lấy thông tin
    $existing_user = $result->fetch_assoc();
    $_SESSION['user_id'] = $existing_user['MaNguoiDung'];
    
    // Cập nhật google_id nếu chưa có
    if ($has_google_id_column && empty($existing_user['google_id'])) {
        $update_sql = "UPDATE nguoi_dung SET google_id = ? WHERE MaNguoiDung = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $google_id, $existing_user['MaNguoiDung']);
        $update_stmt->execute();
        $update_stmt->close();
    }
} else {
    // Tạo user mới
    $vai_tro = 'user';
    $ngay_tao = date('Y-m-d H:i:s');
    $mat_khau_random = bin2hex(random_bytes(8)); // Mật khẩu ngẫu nhiên cho tài khoản Google
    
    // Kiểm tra có cột avatar và google_id không
    $check_avatar = $conn->query("SHOW COLUMNS FROM nguoi_dung LIKE 'avatar'");
    $has_avatar_column = ($check_avatar->num_rows > 0);
    
    if ($has_google_id_column && $has_avatar_column) {
        $insert_sql = "INSERT INTO nguoi_dung (HoTen, Email, MatKhau, VaiTro, NgayTao, google_id, avatar) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sssssss", $name, $email, $mat_khau_random, $vai_tro, $ngay_tao, $google_id, $avatar);
    } elseif ($has_google_id_column) {
        $insert_sql = "INSERT INTO nguoi_dung (HoTen, Email, MatKhau, VaiTro, NgayTao, google_id) VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ssssss", $name, $email, $mat_khau_random, $vai_tro, $ngay_tao, $google_id);
    } else {
        $insert_sql = "INSERT INTO nguoi_dung (HoTen, Email, MatKhau, VaiTro, NgayTao) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sssss", $name, $email, $mat_khau_random, $vai_tro, $ngay_tao);
    }
    
    $insert_stmt->execute();
    $_SESSION['user_id'] = $conn->insert_id;
    $insert_stmt->close();
}

$stmt->close();
$conn->close();

// Bước 4: Lưu thông tin user vào session
$_SESSION['user_logged_in'] = true;
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;
$_SESSION['user_avatar'] = $avatar;
$_SESSION['user_google_id'] = $google_id;
$_SESSION['login_method'] = 'google';

// Bước 5: Chuyển hướng về trang chủ
header('Location: index.php');
exit();
?>
