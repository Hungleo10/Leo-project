<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Thanh toán</title>
	<link rel="stylesheet" type="text/css" href="CSS/table.css">
</head>
<body>
	<?php
		include 'Connect.php';
		include 'menu.php';
	?>
	<table>
		<caption>Thanh toán</caption>
		<tr>
			<th>STT</th>
			<th>Mã thanh toán</th>
			<th>Tên sinh viên</th>
			<th>Mã hợp đồng</th>
			<th>Ngày thanh toán</th>
			<th>Số tiền</th>
			<th>
				<a class="them" href="inser_tt.php">Thêm</a>
			</th>
		</tr>
		<?php
			$sql = "SELECT * FROM thanhtoan, hopdong, sinhvien 
					WHERE thanhtoan.MaHD = hopdong.MaDH 
					AND hopdong.MaSV = sinhvien.MaSV";
			$query = mysqli_query($conn, $sql);
			if(mysqli_num_rows($query) == 0){
				echo "Chưa có dữ liệu hiện thị";
			}
			else{
				$stt = 0;
				while($leo = mysqli_fetch_array($query)){
					$stt++;
				echo "
					<tr>
						<td>".$stt."</td>
						<td>".$leo['MaTT']."</td>
						<td>".$leo['HoTen']."</td>
						<td>".$leo['MaHD']."</td>
						<td>".$leo['NgayThanhToan']."</td>
						<td>".$leo['SoTien']."</td>
						<td>
							<a class='sua'
			                   href='update_tt.php?MaTT=".$leo['MaTT']."'>
			                   Sửa
			                </a>

			                <a class='xoa'
				                href='delete_tt.php?MaTT=".$leo['MaTT']."'
				                onclick='return xacnhan()'>
				                Xóa
			                </a>
						</td>
					</tr>
				";
				}
			}
		?>
	</table>
	<script>
		function xacnhan() {
			return confirm("Xóa????");
		}
	</script>
</body>
</html>