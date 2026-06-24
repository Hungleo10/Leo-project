<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Thêm sinh viên</title>
	<link rel="stylesheet" type="text/css" href="CSS/form.css">
</head>
<body>
	<?php
	include 'connect.php';
	?>
	<?php
		if(isset($_POST['them'])){
			$masv = $_POST['masv'];
			$hoten = $_POST['hoten'];
			$gioitinh = isset($_POST['gioitinh'])
			 ? $_POST['gioitinh']
			 : '';
			$ngaysinh = $_POST['ngaysinh'];
			$sdt = $_POST['sdt'];
			$email = $_POST['email'];

			$sql = "INSERT INTO SinhVien (MaSV, HoTen, GioiTinh, NgaySinh, SDT, Email)
			VALUES('$masv', '$hoten', '$gioitinh', '$ngaysinh', '$sdt', '$email')";
			$query = mysqli_query($conn,$sql);
			if($query){
				header("Location: sinhvien.php");
					exit();
				}
			else{
				echo "Lỗi";
			}
		}
	?>
	<form name="form1" method="POST" action="">

    <h2>THÊM SINH VIÊN</h2>
    <div class="form-group">

        <label>Mã sinh viên</label>

        <div class="input-box">

            <input type="text" name="masv">

        </div>

    </div>

    <div class="form-group">

        <label>Họ tên</label>

        <div class="input-box">

            <input type="text" name="hoten">

        </div>

    </div>

    <div class="form-group">

        <label>Giới tính</label>

        <div class="input-box radio-group">

            <input type="radio"
                   name="gioitinh"
                   value="Nam"> Nam

            <input type="radio"
                   name="gioitinh"
                   value="Nữ"> Nữ

        </div>

    </div>

    <div class="form-group">

        <label>Ngày sinh</label>

        <div class="input-box">

            <input type="date"
                   name="ngaysinh">

        </div>

    </div>

    <div class="form-group">

        <label>Số điện thoại</label>

        <div class="input-box">

            <input type="text"
                   name="sdt">

        </div>

    </div>

    <div class="form-group">

        <label>Email</label>

        <div class="input-box">

            <input type="email"
                   name="email">

        </div>

    </div>

    <div class="btn-group">

        <input class="btn them" type="submit" name="them" value="Thêm">

        <input class="btn huy" type="reset" value="Hủy">

    </div>
	</form>
</body>
</html>