<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hiện thị sinh viên</title>
</head>
<body>
	<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Sinh viên</title>

    <link rel="stylesheet" href="CSS/table.css">

</head>

<body>
<?php
include 'connect.php';
include 'menu.php';
?>
<table>
	<caption>Danh sách sinh viên</caption>
	<tr>
	    <th>STT</th>
	    <th>Mã SV</th>
	    <th>Họ tên</th>
	    <th>Giới tính</th>
	    <th>Ngày sinh</th>
	    <th>SDT</th>
	    <th>Email</th>

	    <th>
	        <a class="them" href="insert_sv.php">
	            Thêm
	        </a>
	    </th>
	</tr>

<?php

$sql = "SELECT * FROM SinhVien";

$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) == 0){

    echo "
    <tr>
        <td colspan='8'>
            Chưa có dữ liệu
        </td>
    </tr>
    ";

}
else{

    $stt = 0;

    while($leo = mysqli_fetch_array($query)){

        $stt++;

        echo "
        <tr>

            <td>".$stt."</td>

            <td>".$leo['MaSV']."</td>

            <td>".$leo['HoTen']."</td>

            <td>".$leo['GioiTinh']."</td>

            <td>".$leo['NgaySinh']."</td>

            <td>".$leo['SDT']."</td>

            <td>".$leo['Email']."</td>

            <td>

                <a class='sua'
                   href='update_sv.php?MaSV=".$leo['MaSV']."'>
                   Sửa
                </a>

                <a class='xoa'
                href='delete_sv.php?MaSV=".$leo['MaSV']."'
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
            return confirm("Chắc chắn xóa???");
        }
    </script>
</body>
</html>
</body>
</html>