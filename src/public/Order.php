<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đã Đặt Hàng - T&A FOOD</title>
    <link rel="stylesheet" href="../styles/home.css">
    <link rel="stylesheet" href="../styles/order.css">
    <link rel="icon" href="https://png.pngtree.com/png-vector/20240423/ourmid/pngtree-fried-pork-meat-with-spicy-korean-sauce--bulgogi-png-image_12306610.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            
            <div class="nav-left">
                <a href="Home.php" class="logo">T&A FOOD</a>
            </div>
                        <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Tìm kiếm món ăn...">
            </div>
            <div class="nav-middle">
                <a href="Home.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Trang chủ</span>
                </a>
                <a href="Menu.php" class="nav-link">
                    <i class="fas fa-utensils"></i>
                    <span>Menu</span>
                </a>
                <a href="#" class="nav-link" id="cart-button">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Giỏ Hàng</span>
                </a>
                <a href="Order.php" class="nav-link active">
                    <i class="fas fa-truck"></i>
                    <span>Đã Đặt Hàng</span>
                </a>
            </div>
            
        </nav>
    </header>

  <main>
    <section class="orders-section">
        <h2>Đơn Hàng Của Bạn</h2>
        <div class="order-details">
            <div class="order-status">
                <h3>Trạng thái đơn hàng</h3>
                <div class="status-timeline">
                    <div class="status-step active">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Đã đặt hàng</span>
                    </div>
                    <div class="status-step">
                        <i class="fas fa-box"></i>
                        <span>Đang chuẩn bị</span>
                    </div>
                    <div class="status-step">
                        <i class="fas fa-truck"></i>
                        <span>Đang giao hàng</span>
                    </div>
                    <div class="status-step">
                        <i class="fas fa-check-circle"></i>
                        <span>Đã giao hàng</span>
                    </div>
                </div>
            </div>
            <div class="order-items">
                <!-- Order items will be dynamically added here -->
            </div>
            <div class="order-summary">
                <h3>Tổng quan đơn hàng</h3>
                <div class="summary-details">
                    <div class="summary-row">
                        <span>Tổng tiền hàng:</span>
                        <span class="order-subtotal"></span>
                    </div>
                    <div class="summary-row">
                        <span>Phí vận chuyển:</span>
                        <span class="shipping-fee">15.000₫</span>
                    </div>
                    <div class="summary-row total">
                        <span>Tổng thanh toán:</span>
                        <span class="order-total"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

</body>
</html>