<?php
$conn = mysqli_connect('localhost', 'root', '', 'menu');
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Lấy ID món ăn
if (isset($_GET['id_mon'])) {
    $id_mon = $_GET['id_mon'];
    $sql = "SELECT * FROM monan WHERE id_mon = $id_mon";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}

// Cập nhật món ăn
if (isset($_POST['update'])) {
    $tenmon = $_POST['tenmon'];
    $mota = $_POST['mota'];
    $hinhanh = $_POST['hinhanh'];

    $sql = "UPDATE monan SET tenmon='$tenmon', mota='$mota', hinhanh='$hinhanh' WHERE id_mon=$id_mon";
    if (mysqli_query($conn, $sql)) {
        header("Location: Menu.php");
        exit;
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa món ăn</title>
<link rel="stylesheet" href="../styles/home.css">
<link rel="stylesheet" href="../styles/editfood.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f0f4ff, #cce5ff);
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        width: 400px;
    }
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
    }
    label {
        font-weight: 500;
        display: block;
        margin-top: 12px;
        color: #333;
    }
    input[type="text"] {
        width: 100%;
        padding: 10px 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }
    input[type="text"]:focus {
        border-color: #5a9df9;
        box-shadow: 0 0 6px rgba(90,157,249,0.4);
        outline: none;
    }
    .btn {
        width: 100%;
        padding: 12px;
        background-color: #4a8ef1;
        color: #fff;
        border: none;
        border-radius: 8px;
        margin-top: 20px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn:hover {
        background-color: #3b7ce0;
    }
    .back-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #4a8ef1;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .back-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
     <!-- Header -->
  <header>
    <nav class="navbar">
        <div class="nav-left">
            <a href="Home.php" class="logo">T&A FOOD</a>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input style="width: 300px;" type="text" placeholder="Tìm kiếm món ăn...">
            </div>
        </div>

            <div class="nav-middle">
        <a href="Home.php" class="nav-link"><i class="fas fa-home"></i><span>Trang chủ</span></a>
        <a href="Menu.php" class="nav-link active" ><i class="fas fa-utensils"></i><span>Menu</span></a>
        <a href="#" class="nav-link" id="cart-button"><i class="fas fa-shopping-basket"></i><span>Giỏ Hàng</span></a>
        <a href="Order.php" class="nav-link"><i clas="fas fa-truck"></i><span>Đã Đặt Hàng</span></a>
      </div>
        
    </nav>
</header>

<div class="container">
    <h2>Sửa thông tin món ăn</h2>
    <form method="post">
        <label>Tên món:</label>
        <input type="text" name="tenmon" value="<?php echo htmlspecialchars($row['tenmon']); ?>" required>

        <label>Mô tả:</label>
        <input type="text" name="mota" value="<?php echo htmlspecialchars($row['mota']); ?>" required>

        <label>Hình ảnh (URL):</label>
        <input type="text" name="hinhanh" value="<?php echo htmlspecialchars($row['hinhanh']); ?>" required>

        <input type="submit" name="update" value="Cập nhật" class="btn">
    </form>
    <a href="Menu.php" class="back-link">← Quay lại Menu</a>
</div>
</body>
</html>
