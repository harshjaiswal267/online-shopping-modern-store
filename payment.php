<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
foreach ($cart as $c) {
    $total += $c["price"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php include "navbar.php"; ?>

<h2 class="section-title">Payment Details</h2>

<div class="cart-box">

    <h3>Order Summary</h3>
    <p>Total Items: <?php echo count($cart); ?></p>
    <p><b>Total Amount: $<?php echo $total; ?></b></p>

    <hr style="margin:20px 0;">

    <h3>Select Payment Method</h3>

    <form action="success.php" method="POST">

        <label><input type="radio" name="paymethod" value="Card Payment" required> Card Payment</label><br><br>

        <label><input type="radio" name="paymethod" value="Cash on Delivery" required> Cash on Delivery (COD)</label><br><br>

        <div style="margin-top:20px;">
            <label>Name on Card</label>
            <input type="text" name="cardname" placeholder="Enter name" required>

            <label>Card Number</label>
            <input type="text" name="cardnumber" placeholder="xxxx-xxxx-xxxx" required>

            <label>Expiry Date</label>
            <input type="text" name="exp" placeholder="MM/YY" required>

            <label>CVV</label>
            <input type="password" name="cvv" placeholder="***" required>
        </div>

        <button type="submit" class="checkout-btn" style="margin-top:25px;">Complete Payment</button>
    </form>

</div>

</body>
</html>
