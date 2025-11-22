<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<?php include "navbar.php"; ?>

<h2 class="section-title">Your Shopping Cart</h2>

<div class="cart-box">

<?php
if (count($cart) == 0) {
    echo "<p>Your cart is empty.</p>";
} else {
    foreach ($cart as $item) {
        echo "
        <div class='cart-item'>
            <img src='{$item['img']}'>
            <div>
                <h3>{$item['name']}</h3>
                <p>\${$item['price']}</p>
            </div>
        </div>
        ";
    }
    echo "<a href='payment.php' class='checkout-btn'>Proceed to Checkout</a>";
}
if (isset($_GET["clear"])) {
    unset($_SESSION["cart"]);
    $_SESSION["cart"] = [];
    echo "<script>alert('Cart cleared successfully!');</script>";
}

?>

</div>

</body>
</html>
