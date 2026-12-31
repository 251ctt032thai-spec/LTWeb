<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nam = 2024;
    $thang = 2;
    $nhuan = 29;
    $khongNhuan = 28;
    echo "<p>Năm: $nam</p>";
    echo "<h1>Kết quả kiểm tra năm nhuận</h1>";
    if (($nam % 4 == 0 && $nam % 100 != 0) || ($nam % 400 == 0)) {
        echo "<p>$nam là năm nhuận.</p>";
        echo "<p>Tháng $thang có: $nhuan ngày</p>";
    } else {
        echo "<p>$nam không phải là năm nhuận.</p>";
        echo "<p>Tháng $thang có: $khongNhuan ngày</p>";
    }
    ?>
</body>
</html>