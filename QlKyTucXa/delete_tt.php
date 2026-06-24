<?php
	include 'Connect.php';
	$matt = $_GET['MaTT'];
	$sql = "DELETE FROM ThanhToan WHERE MaTT = '$matt'";
	$query = mysqli_query($conn,$sql);
	if($query){
		header("Location: thanhtoan.php");
		exit();
	}
	else{
		echo"Lỗi";
	}
?>