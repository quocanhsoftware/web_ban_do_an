<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Giỏ hàng</title>
<link rel="stylesheet" href="../styles/menu.css">
</head>

<header>
   <nav class="navbar">
        <div class="nav-left">
            <a href="home.php" class="logo">T&A FOOD</a>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Tìm kiếm món ăn...">
            </div>
        </div>

        <div class="nav-middle">
            <a href="Home.php" class="nav-link"><i class="fas fa-home"></i><span>Trang chủ</span></a>
            <a href="Menu.php"class="nav-link"><i class="fas fa-utensils"></i><span>Menu</span></a>
            <a href="View_cart.php"  class="nav-link active"  id="cart-button"><i class="fas fa-shopping-basket"></i><span>Giỏ Hàng</span></a>
            <a href="Order.php" class="nav-link"><i class="fas fa-truck"></i><span>Đã Đặt Hàng</span></a>
        </div>
    </nav>
</header>
<body>

<h2>Giỏ Hàng Của Bạn</h2>

<?php if (!empty($_SESSION['cart'])): ?>
  <table border="1" cellpadding="10" cellspacing="0" style="margin-top: 100px;">
    <tr>
      <th>Hình ảnh</th>
      <th>Tên món</th>
      <th>Mô tả</th>
      <th>Số lượng</th>
      <th>Thao tác</th>
    </tr>
    <?php foreach ($_SESSION['cart'] as $item): ?>
    <tr>
      <td><img src="<?php echo $item['hinhanh']; ?>" width="100"></td>
      <td><?php echo htmlspecialchars($item['tenmon']); ?></td>
      <td><?php echo htmlspecialchars($item['mota']); ?></td>
      <td><?php echo $item['soluong']; ?></td>
      <td><a href="cart.php?action=remove&id_mon=<?php echo $item['id_mon']; ?>">Xóa</a></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <br>
<?php else: ?>
  <p>Giỏ hàng trống.</p>
  <a href="Menu.php">← Quay lại Menu</a>
<?php endif; ?>

</body>
</html>
