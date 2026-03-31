<?php
include "db1.php";

// Search
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Category filter
$cat = "";
if (isset($_GET['cat'])) {
    $cat = mysqli_real_escape_string($conn, $_GET['cat']);
}

// Query Start
$sql = "SELECT * FROM products WHERE 1";

// Append search
if ($search != "") {
    $sql .= " AND  name LIKE '%$search%'";
}

// Append category filter
if ($cat != "") {
    $sql .= " AND category_id = '$cat'";
}

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
    <style>
        a{color:black;
    background-color: blueviolet;
    }
    </style>
</head>

<body>

<h2>Our Products</h2>

<!-- Search bar -->
<form method="GET" action="">
    <input type="text" name="search" placeholder="Search products..." value="<?php echo $search; ?>">
    <button type="submit">Search</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;


<!-- Category Filter -->

    <select name="cat">
        <option value="">All Categories</option>
        <?php
        $cat_sql = mysqli_query($conn,"SELECT * FROM categories");
        while($c = mysqli_fetch_assoc($cat_sql)){ ?>
            <option value="<?= $c['id']; ?>" <?= ($cat == $c['id'])?'selected':''; ?>>
                <?= $c['category_name']; ?>
            </option>
        <?php } ?>
    </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <button type="submit">Filter</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</form><br><br>

<div class="product-grid">
<?php
while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product-card">
        <img src="images/<?php echo $row['image']; ?>" width="200">

        <h3><?php echo $row['name']; ?></h3>

        <p>₹ <?php echo $row['price']; ?></p>

        <a href="product_view.php?id=<?= $row['id']; ?>" class="btn">View Details</a>

        <a href="AddtoCart.php?id=<?= $row['id']; ?>" class="btn">Add to Cart</a>

        <a href="wishlist_add.php?product_id=<?= $row['id']; ?>" class="btn">♡ Wishlist</a>
    </div>
<?php } ?>
</div>

</body>
</html>
