<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hiện thị bảng hợp đồng</title>
	<link rel="stylesheet" type="text/css" href="CSS/table.css">
</head>
<body>
	<?php 
		include 'connect.php';
		include 'menu.php';
	?>
	<table>
		<caption>Danh sánh hợp đồng</caption>
		<tr>
			<th>STT</th>
			<th>Mã hợp đồng</th>
			<th>Mã sinh viên</th>
			<th>Mã phòng</th>
			<th>Ngày bắt đầu</th>
			<th>Ngày kết thúc</th>
			<th>
				<a class="them" href="insert_hd.php">Thêm</a>
			</th>
		</tr>
		<?php
			$sql = "SELECT * FROM HopDong" ;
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
						<td>".$leo['MaDH']."</td>
						<td>".$leo['MaSV']."</td>
						<td>".$leo['MaPhong']."</td>
						<td>".$leo['NgayBatDau']."</td>
						<td>".$leo['NgayKetThuc']."</td>
						<td>
							<a class='sua'
			                   href='update_hopdong.php?MaDH=".$leo['MaDH']."'>
			                   Sửa
			                </a>

			                <a class='xoa'
				                href='delete_hopdong.php?MaDH=".$leo['MaDH']."'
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
		function xacnhan(){
			return confirm("Muốn xóa??");
		}

	</script>
</body>
</html>