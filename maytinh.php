<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $soA=15;
    $soB=5;
    $phepToan="+";

    echo "<h2>Máy Tính PHP đơn giản </h2>";
    echo "<p>A = <strong>$soA</strong>; B = <strong>$soB</strong>; Phép toán: <strong>$phepToan</strong> </p>";
    if($phepToan=="+") {
        $ketQua=$soA+$soB;
        echo "<p>Kết quả: <strong>$ketQua</strong></p>";
    } elseif ($phepToan=="-") {
        $ketQua=$soA-$soB;
        echo "<p>Kết quả: <strong>$ketQua</strong></p>";
    } elseif ($phepToan=="*") {
        $ketQua=$soA*$soB;
        echo "<p>Kết quả: <strong>$ketQua</strong></p>";
    } elseif ($phepToan=="/") {
        if ($soB==0) {
            echo "<p style='color:red'>Lỗi: Không thể chia cho 0.</p>";
        } else {
            $ketQua=$soA/$soB;
            echo "<p>Kết quả:$soA/ $soB = <strong>$ketQua</strong></p>";
        }
    } else {
        echo "<p>Lỗi: Phép toán không hợp lệ!</p>";
    }
    ?>
</body>
</html>