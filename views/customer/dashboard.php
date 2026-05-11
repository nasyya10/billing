<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $data['title']; ?></title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['customer_name']; ?></h1>
    <p>Customer ID: <?php echo $_SESSION['customer_code']; ?></p>
    <hr>
    <ul>
        <li><a href="#">Status Internet</a></li>
        <li><a href="#">Lihat Tagihan & Bayar</a></li>
        <li><a href="<?php echo URLROOT; ?>/CustomerAuthController/logout">Logout</a></li>
    </ul>
</body>
</html>
