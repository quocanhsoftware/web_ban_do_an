<?php
$conn = mysqli_connect('localhost', 'root', '', 'menu');
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

    $id_mon = $_GET['id_mon'];
    $sql = "DELETE FROM monan WHERE id_mon = $id_mon";
    mysqli_query($conn, $sql);
    header("Location: Menu.php");
    exit;

mysqli_close($conn);
?>
