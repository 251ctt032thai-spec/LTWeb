<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $diemTB = 8.5;
    if ($diemTB >= 9.0) {
        $xepLoai = "Xuất sắc";
    }else if ($diemTB >= 8.0) {
        $xepLoai = "Giỏi";
    } else if ($diemTB >= 6.5) {
        $xepLoai = "Khá";
    } else if ($diemTB >= 5.0) {
        $xepLoai = "Trung bình";
    } else {
        $xepLoai = "Chưa đạt";
    }
    echo "<h1>Kết quả xếp loại học lực</h1>";
    echo "<p>Điểm trung bình: $diemTB</p>";
    echo "<p>Xếp loại: $xepLoai</p>";
    ?>
</body>
</html>