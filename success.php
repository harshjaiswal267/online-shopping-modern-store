<?php 
session_start();
$method = $_POST["paymethod"];
$_SESSION["cart"] = []; // clear cart
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Successful</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="cart-box" style="text-align:center;">
    <h2>🎉 Order Placed Successfully!</h2>
    <p>Your payment method: <b><?php echo $method; ?></b></p>
    <p>Thank you for shopping with ModernStore.</p>

    <a href="index.php" class="checkout-btn" style="margin-top:20px;">Go to Home</a>
</div>

</body>
</html>
