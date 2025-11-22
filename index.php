<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Modern Store- Home</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="hero">
    <h1>Upgrade Your Style</h1>
    <p>Premium clothing for everyone.</p>
    <a href="products.php" class="btn">Shop Now</a>
</div>

<h2 class="section-title">Categories</h2>
<div class="category-container">

    <div class="category-card">
        <img src="mens collection.jpg">
        <h3>Men's Collection</h3>
    </div>

    <div class="category-card">
        <img src="womens collection.jpg">
        <h3>Women's Fashion</h3>
    </div>

    <div class="category-card">
        <img src="asse.jpg">
        <h3>Accessories</h3>
    </div>

</div>

<h2 class="section-title">Featured Products</h2>
<div class="product-grid">

    <div class="product-card">
        <img src="shirt.jpg">
        <h3>Classic Shirt</h3>
        <p>$20</p>
        <a href="products.php" class="btn small-btn">View</a>
    </div>

    <div class="product-card">
        <img src="hudi.jpg">
        <h3>Premium Hoodie</h3>
        <p>$35</p>
        <a href="products.php" class="btn small-btn">View</a>
    </div>

    <div class="product-card">
        <img src="pants.jpg">
        <h3>Formal Pants</h3>
        <p>$30</p>
        <a href="products.php" class="btn small-btn">View</a>
    </div>

</div>

</body>
</html>
