<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $celsius = 37;
    $fahrenheit = ($celsius * 9/5) + 32;
    $kelvin = $celsius + 273.15;
    echo "<h2>Chuyển đổi nhiệt độ</h2>";
    echo "Nhiệt độ: <strong>$celsius °C</strong>";
    echo "<br>";
    echo "Fahrenheit: <strong>$fahrenheit °F</strong>";
    echo "<br>";
    echo "Kelvin: <strong>$kelvin K</strong>";
    ?>
</body>
</html>