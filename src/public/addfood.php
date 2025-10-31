
<?php
$tenmon=$_POST['tenmon'];
$mota=$_POST['mota'];
$hinhanh=$_POST['hinhanh'];

?>
<?php
//Mở kết nối
$conn = mysqli_connect('localhost', 'root', '', 'menu');

//Truy vấn 
$sql = "INSERT INTO monan (tenmon, mota, hinhanh) VALUES ('$tenmon', '$mota', '$hinhanh')";
$result = mysqli_query($conn, $sql);
if($result){
    header("Location: Menu.php");
    exit();
}
mysqli_close($conn);
?>