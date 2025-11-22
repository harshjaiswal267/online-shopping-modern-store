<?php include "products.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Amazon Clone</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2 class="logo">Amazon Clone</h2>
</div>

<!-- BANNER -->
<div class="banner">
    <h1>Welcome to Amazon Clone</h1>
</div>

<!-- PRODUCTS SECTION -->
<h2 class="section-title">Featured Products</h2>

<div class="product-container">
    <?php foreach($products as $p): ?>
        <div class="product">
            <img src="<?php echo $p['image']; ?>" alt="">
            <h3><?php echo $p['name']; ?></h3>
            <p>₹<?php echo $p['price']; ?></p>
            <button>Add to Cart</button>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
