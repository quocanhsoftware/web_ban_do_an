<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'menu');

// Lấy action từ URL (add / remove / clear)
$action = $_GET['action'] ?? '';
$id_mon = $_GET['id_mon'] ?? 0;

switch($action) {
    case 'add':
        // Lấy thông tin món ăn từ DB
        $sql = "SELECT * FROM monan WHERE id_mon = $id_mon LIMIT 1";
        $result = mysqli_query($conn, $sql);
        $mon = mysqli_fetch_assoc($result);

        if ($mon) {
            $mon = [
                'id_mon' => $mon['id_mon'],
                'tenmon' => $mon['tenmon'],
                'mota' => $mon['mota'],
                'hinhanh' => $mon['hinhanh'],
                'soluong' => 1
            ];

            // Nếu giỏ hàng chưa tồn tại → tạo mới
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            // Nếu món đã có trong giỏ → tăng số lượng
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id_mon'] == $mon['id_mon']) {
                    $item['soluong']++;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = $mon;
            }
        }
        header('Location: Menu.php');
        break;

    case 'remove':
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id_mon'] == $id_mon) {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }
        header('Location: Menu.php');
        break;

    case 'clear':
        unset($_SESSION['cart']);
        header('Location: Menu.php');
        break;

    default:
        header('Location: Menu.php');
}
?>
