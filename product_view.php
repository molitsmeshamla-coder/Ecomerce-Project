<?php
include "db1.php";

if (!isset($_GET['id'])) {
    header("Location: productlist.php");
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT p.*, c.category_name 
        FROM products p 
        LEFT JOIN categories c 
        ON p.category_id = c.id
        WHERE p.id = $id";

$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

// If no product found
if (!$product) {
    echo "Product not found!";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $product['product_name']; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        a{
            color:black;
            background-color: blueviolet;
        }
    </style>
</head>
<body>

<div class="product-view-container">

    <div class="product-image">
        <img src="images/<?= $product['image']; ?>" width="350">
    </div>

    <div class="product-details">
        <h2><?= $product['name']; ?></h2>

        <p><strong>Category:</strong> <?= $product['category_name']; ?></p>

        <p><strong>Price:</strong> ₹ <?= $product['price']; ?></p>

        <p><strong>Stock:</strong> 
            <?php if ($product['stock'] > 0) { ?>
                <span style="color:green;">In Stock</span>
            <?php } else { ?>
                <span style="color:red;">Out of Stock</span>
            <?php } ?>
        </p>

        <p><?= $product['description']; ?></p>

        <?php if ($product['stock'] > 0) { ?>
            <a href="AddtoCart.php?id=<?= $product['id']; ?>" class="btn">Add to Cart</a>
        <?php } ?>

        <a href="wishlist_add.php?id=<?= $product['id']; ?>" class="btn">♡ Add to Wishlist</a>
    </div>
</div>

<hr>

<h3>Related Products</h3>
<div class="product-grid">

<?php
$cat = $product['category_id'];

$related = mysqli_query($conn,
    "SELECT * FROM products 
     WHERE category_id = $cat 
     AND id != $id 
     LIMIT 4"
);

while ($r = mysqli_fetch_assoc($related)) { ?>
    <div class="product-card">
        <img src="images/<?= $r['image']; ?>" width="150">
        <h4><?= $r['name']; ?></h4>
        <p>₹ <?= $r['price']; ?></p>
        <a href="product_view.php?id=<?= $r['id']; ?>" class="btn">View</a>
    </div>
<?php } ?>

</div>

</body>
</html>
