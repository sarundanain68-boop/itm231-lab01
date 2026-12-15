<?php
    date_default_timezone_set('Asia/Bangkok');
    $ShopName = 'ITM Coffee Shop';
    $now = date('d/m/Y H:i');

    $features = 'อเมริกาโน่';
    $price = 60;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
</head>
<body>
    <h1>
        <?=$ShopName ?>
    </h1>
    <p>
        Time now ... <?=$now ?>
    </p>
    <p>
        สินค้าแนะนำ <?=$features ?> ราคา <?=$price ?> บาท
    </p>
</body>
</html>