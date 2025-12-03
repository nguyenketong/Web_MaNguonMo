<?php
session_start();
header('Content-Type: application/json');

// Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$product_id = intval($_POST['product_id'] ?? $_GET['product_id'] ?? 0);

switch ($action) {
    case 'add':
        // Thêm sản phẩm vào giỏ
        if ($product_id > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]++;
            } else {
                $_SESSION['cart'][$product_id] = 1;
            }
            echo json_encode([
                'success' => true,
                'message' => 'Đã thêm vào giỏ hàng',
                'cart_count' => array_sum($_SESSION['cart'])
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID sản phẩm không hợp lệ']);
        }
        break;

    case 'update':
        // Cập nhật số lượng
        $change = intval($_POST['change'] ?? 0);
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $change;
            if ($_SESSION['cart'][$product_id] <= 0) {
                unset($_SESSION['cart'][$product_id]);
            }
            echo json_encode([
                'success' => true,
                'cart_count' => array_sum($_SESSION['cart'])
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không có trong giỏ']);
        }
        break;

    case 'remove':
        // Xóa sản phẩm
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            echo json_encode([
                'success' => true,
                'message' => 'Đã xóa sản phẩm',
                'cart_count' => array_sum($_SESSION['cart'])
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không có trong giỏ']);
        }
        break;

    case 'get_count':
        // Lấy số lượng sản phẩm trong giỏ
        echo json_encode([
            'success' => true,
            'cart_count' => array_sum($_SESSION['cart'])
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
}
?>
