<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu</title>
  <link rel="stylesheet" href="../styles/menu.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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
            <a href="Menu.php" class="nav-link active"><i class="fas fa-utensils"></i><span>Menu</span></a>
            <a href="View_cart.php" class="nav-link" id="cart-button"><i class="fas fa-shopping-basket"></i><span>Giỏ Hàng</span></a>
            <a href="Order.php" class="nav-link"><i class="fas fa-truck"></i><span>Đã Đặt Hàng</span></a>
        </div>
    </nav>
</header>

<body>

<?php
// Kết nối DB
$conn = mysqli_connect('localhost', 'root', '', 'menu');
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// --- Phân trang ---
$limit = 2; // số món ăn mỗi trang (tùy bạn)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Truy vấn có phân trang
$sql = "SELECT * FROM monan LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql);

// Tổng số dòng để tính số trang
$total_sql = "SELECT COUNT(*) as total FROM monan";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_pages = ceil($total_row['total'] / $limit);

?>

<section class="menu-section" id="menuCategories">
  <div class="section-header">
    <h2>Khám Phá Thực Đơn Của Chúng Tôi</h2>
  </div>

  <div class="menu-categories">
    <div class="menu-items-container">
      <?php 
      $count = 0;
      while ($row = mysqli_fetch_assoc($result)) { 
          // Mỗi 3 món ăn tạo 1 hàng mới
          if ($count % 3 == 0) echo '<div class="menu-row">'; 

          // Xử lý đường dẫn ảnh
          $imgPath = $row['hinhanh'];
          if (str_contains($imgPath, 'C:\\') || str_contains($imgPath, 'C:/')) {
              $imgPath = '../images/no-image.jpg';
          }
      ?>
        <div class="menu-item">
          <div class="menu-card">
            <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($row['tenmon']); ?>" />
            <div class="menu-info">
              <h3><?php echo htmlspecialchars($row['tenmon']); ?></h3>
              <p><?php echo htmlspecialchars($row['mota']); ?></p>
              <a href="Cart.php?action=add&id_mon=<?php echo $row['id_mon']; ?>" class="order-button">Thêm Giỏ Hàng</a>
              <div class="action-buttons">
                <a href="editfood.php?id_mon=<?php echo $row['id_mon']; ?>" class="edit-button">Sửa</a>
                <a href="deletefood.php?id_mon=<?php echo $row['id_mon']; ?>" class="delete-button" onclick="return confirm('Bạn có chắc muốn xóa món này không?');">Xóa</a>
              </div>
            </div>
          </div>
        </div>
      <?php
          $count++;
          if ($count % 3 == 0 || $count == mysqli_num_rows($result)) {
              echo '</div>'; // đóng row
          }
      }
      ?>
    </div>
  </div>
</section>
<div class="pagination" style="text-align:center; margin-top:20px;">
  <?php
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $page) {
            echo "<span>|$i|</span>";
        } else {
            echo "<a href='Menu.php?page=$i'>$i</a>";
        }
    }
  ?>
</div>

<!-- Form thêm món ăn -->
<form action="addfood.php" method="post">
  <h3>Thêm món ăn mới</h3>
  <input type="text" name="tenmon" placeholder="Tên món ăn" required>
  <input type="text" name="mota" placeholder="Mô tả món ăn" required>
  <input type="text" name="hinhanh" placeholder="Đường dẫn hình ảnh (VD: ../images/pho.jpg)" required>
  <input type="submit" value="Thêm món ăn">
</form>

<?php mysqli_close($conn); ?>

</body>
</html>
