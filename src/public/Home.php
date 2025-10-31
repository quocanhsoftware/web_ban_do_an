<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home - Giao Đồ Ăn</title>
  <link rel="icon" href="https://png.pngtree.com/png-vector/20240423/ourmid/pngtree-fried-pork-meat-with-spicy-korean-sauce--bulgogi-png-image_12306610.png" type="image/png">
  <link rel="stylesheet" href="../styles/home.css"/>
  <link rel="stylesheet" href="../styles/menu.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
</head>
<body>
  <!-- Header -->
  <header>
    <nav class="navbar">
        <div class="nav-left">
            <a href="Home.php" class="logo">T&A FOOD</a>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Tìm kiếm món ăn...">
            </div>
        </div>

            <div class="nav-middle">
        <a href="Home.php" class="nav-link active"><i class="fas fa-home"></i><span>Trang chủ</span></a>
        <a href="Menu.php" class="nav-link"><i class="fas fa-utensils"></i><span>Menu</span></a>
        <a href="#" class="nav-link" id="cart-button"><i class="fas fa-shopping-basket"></i><span>Giỏ Hàng</span></a>
        <a href="Order.php" class="nav-link"><i clas="fas fa-truck"></i><span>Đã Đặt Hàng</span></a>
      </div>
        
    </nav>
</header>

  <!-- Hero Section -->
  <main>
    <section class="hero">
      <div class="hero-content">
        <h1>Đặt đồ ăn ngon<br>Giao hàng tận nơi</h1>
        <p>Thưởng thức món ăn yêu thích với dịch vụ giao hàng miễn phí</p>
        <button class="order-now">Đặt Ngay</button>
      </div>
    </section>

<?php
// Kết nối DB
$conn = mysqli_connect('localhost', 'root', '', 'menu');
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

$sql = "SELECT * FROM monan LIMIT 3";
$result = mysqli_query($conn, $sql);
?>

<section class="menu-section" id="menuCategories">
<div class="section-header">
        <h2>Danh Mục Món Ăn</h2>
        <a href="Menu.php" class="view-all">Xem tất cả <i class="fas fa-arrow-right"></i></a>
      </div>

  <div class="menu-categories">
    <div class="menu-row">
      <?php 
      $count = 0;
      while($row = mysqli_fetch_assoc($result)) { 
          if ($count > 0 && $count % 3 == 0) {
              echo '<div class="menu-row"></div>';
          }
      ?>
        <div class="menu-item">
          <div class="menu-card">
            <img src="<?php echo $row['hinhanh']; ?>" alt="<?php echo $row['tenmon']; ?>" />
            <div class="menu-info">
              <h3><?php echo $row['tenmon']; ?></h3>
              <p><?php echo $row['mota']; ?></p>
              <a href="Menu.php" class="order-button">Xem Menu</a>
            </div>
          </div>
        </div>
      <?php 
          $count++;
      } 
      ?>
    </div>
  </div>
</section>
<?php mysqli_close($conn); ?>


  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-section about">
        <h3>Về QAFoody</h3>
        <p>Dịch vụ giao đồ ăn trực tuyến hàng đầu, mang đến trải nghiệm ẩm thực tuyệt vời.</p>
        <div class="contact-info">
          <p><i class="fas fa-phone"></i> 083 6729 180</p>
          <p><i class="fas fa-envelope"></i> qanhhuecity@gmail.com </p>
          <p><i class="fas fa-map-marker-alt"></i> 470 Đ.Trần Đại Nghĩa, Quận Ngũ Hành Sơn, Đà Nẵng </p>
        </div>
      </div>
      <div class="footer-section links">
        <h3>Liên Kết Nhanh</h3>
        <ul>
          <li><a href="/about">Về Chúng Tôi</a></li>
          <li><a href="/contact">Liên Hệ</a></li>
          <li><a href="/faq">FAQ</a></li>
          <li><a href="/terms">Điều Khoản</a></li>
        </ul>
      </div>
      <div class="footer-section social">
        <h3>Theo Dõi Chúng Tôi</h3>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
        
        <div class="app-download">
            <h4>Tải ứng dụng</h4>
            <div class="app-buttons">
                <a href="#"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store"></a>
                <a href="#"><img src="https://play.google.com/intl/en_us/badges/static/images/badges/en_badge_web_generic.png" alt="Google Play"></a>
            </div>
        </div>
      </div>
    </div>
  </footer>
 
</body>
</html>
