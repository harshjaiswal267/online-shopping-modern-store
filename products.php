<?php
session_start();

$items = [
    ["id"=>1,"name"=>"Classic Shirt","price"=>20,"img"=>"shirtss.jpg"],
    ["id"=>2,"name"=>"Premium Hoodie","price"=>35,"img"=>"hudii.jpg"],
    ["id"=>3,"name"=>"Formal Pants","price"=>30,"img"=>"pantss.jpg"]
    
];
if (isset($_GET["add"])) {
    $id = $_GET["add"];
    $_SESSION["cart"][] = $items[$id-1];
    echo "<script>alert('Added to Cart');</script>";
}


if (isset($_GET["add"])) {
    $id = $_GET["add"];
    $_SESSION["cart"][] = $items[$id-1];
    echo "<script>alert('Added to Cart');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php include "navbar.php"; ?>

<h2 class="section-title">All Products</h2>
<div class="product-grid">

<?php foreach($items as $p): ?>
    <div class="product-card">
        <img src="<?php echo $p['img']; ?>">
        <h3><?php echo $p['name']; ?></h3>
        <p>$<?php echo $p['price']; ?></p>
        <a href="products.php?add=<?php echo $p['id']; ?>" class="btn small-btn">Add to Cart</a>
    </div>
<?php endforeach; ?>

</div>

</body>
</html>
