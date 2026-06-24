<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hiện thị phòng</title>
	<link rel="stylesheet" type="text/css" href="CSS/table.css">
</head>
<body>
	<?php
		include 'connect.php';
		include 'menu.php';
	 ?>
	 <table>
	 	<caption>Phòng</caption>
	 	<tr>
	 		<th>STT</th>
	 		<th>Mã phòng</th>
	 		<th>Tên phòng</th>
	 		<th>Sức chứa</th>
	 		<th>Giá phòng</th>
	 		<th>Mã tòa</th>
	 		<th>
	 			<a class =" them " href="insert_phong.php">Thêm</a>
	 		</th>
	 	</tr>
	 	<?php
	 		$sql = "SELECT * FROM Phong";
	 		$query = mysqli_query($conn,$sql);
	 		if(mysqli_num_rows($query) == 0)
	 			echo"Chưa có dữ liệu hiện thị";
	 		else
	 			$stt = 0;

   			while($leo = mysqli_fetch_array($query)){

	        $stt++;

	        echo "
	        <tr>

	            <td>".$stt."</td>

	            <td>".$leo['MaPhong']."</td>

	            <td>".$leo['TenPhong']."</td>

	            <td>".$leo['SucChua']."</td>

	            <td>".$leo['GiaPhong']."</td>

	            <td>".$leo['MaToa']."</td>
	            <td>

	                <a class='sua'
	                   href='update_phong.php?MaToa=".$leo['MaToa']."'>
	                   Sửa
	                </a>

	                <a class='xoa'
	                href='delete_phong.php?MaToa=".$leo['MaToa']."'
	                onclick='return xacnhan()'>
	                Xóa
	                </a>

	            </td>

	        </tr>
	        ";
	    }
	 	 ?>
	 </table>
	 <script>
	 	function xacnhan() {
	 		return confirm("Xóa??");
	 	}
	 </script>
</body>
</html>
