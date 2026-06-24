<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kết nối</title>
</head>
<body>
    <?php

        $conn = mysqli_connect(
            "localhost",
            "root",
            "",
            "QLKyTucXa"
        );

        mysqli_set_charset($conn,"utf8");

        if(!$conn){
            die("Kết nối thất bại");
        }

        ?>
</body>
</html>
