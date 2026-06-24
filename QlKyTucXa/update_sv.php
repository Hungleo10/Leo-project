<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sửa sinh viên</title>
	<link rel="stylesheet" type="text/css" href="CSS/update.css">
</head>
<body>
	<?php
		include 'Connect.php';
	?>
	<?php
		$masv = $_GET['MaSV'];
		$sql = "SELECT * FROM SinhVien WHERE MaSV = '$masv'";
		$query = mysqli_query($conn,$sql);
		$a = mysqli_fetch_array($query);
	?>
	<form name="form1" method="POST" action="">
		<div class="cotainner">
			<div class="left">
				<label for="masv">Mã sinh viên</label><br>
				<label for="hoten">Họ tên</label><br>
				<label for="gioitinh">Giới tính</label><br>
				<label for="ngaysinh">Ngày sinh</label><br>
				<label for="sdt">SDT</label><br>
				<label for="email">Email</label>
			</div>
			<div class="right">
				<input type="text" name="masv" id="masv" readonly value="<?php echo $a['MaSV'];?>"><br>
				<input type="text" name="hoten" id="hoten" value=" <?php echo $a['HoTen']; ?>"><br>
				<input type="radio" name="gioitinh" value="Nam">Nam
				<input type="radio" name="gioitinh" value="Nữ">Nữ<br>
				<input type="date" name="ngaysinh" id="ngaysinh" value="<?php echo $a['NgaySinh']; ?>"><br>
				<input type="number" name="sdt" id="sdt" value="<?php echo $a['SDT']; ?>"><br>
				<input type="email" name="email" id="email" value="<?php echo $a['Email'] ?>">
			</div>
			<input type="submit" name="sua" value="Sửa">
			<input type="reset" name="huy" value="Hủy">
		</div>
	</form>
	<?php
		if(isset($_POST['sua'])){
			$masv = $_POST['masv'];
			$hoten = $_POST['hoten'];
			$gioitinh = $_POST['gioitinh'];
			$ngaysinh = $_POST['ngaysinh'];
			$sdt = $_POST['sdt'];
			$email = $_POST['email'];

			$sql_update = " UPDATE SinhVien SET
				MaSV = '$masv',
				HoTen = '$hoten',
				GioiTinh = '$gioitinh',
				NgaySinh = '$ngaysinh',
				SDT = '$sdt',
				Email = '$email'
				WHERE MaSV = '$masv'
				";

				if (mysqli_query($conn,$sql_update)) {
					header("Location: sinhvien.php");
					exit();
				}
				else{
					echo "Lỗi";
				}
		}
	?>
</body>
</html>