<?php
include 'connect.php';
$masv = $_GET['MaSV'];
echo $masv;
$sql = "DELETE FROM sinhvien Where MaSV = '$masv'";
$query = mysqli_query($conn,$sql);
if ($query) {
	header("Location: sinhvien.php");
	exit();
}
else{
	echo"Không xóa được";
}
?>