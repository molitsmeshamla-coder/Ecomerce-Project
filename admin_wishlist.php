<?php
include "db1.php";

// Admin sees ALL users' wishlist items
$sql = "
SELECT wishlist.*, users.firstname, products.name, products.price, products.image
FROM wishlist
JOIN products ON wishlist.product_id = products.id
JOIN users ON wishlist.user_id = users.id
ORDER BY wishlist.user_id ASC
";

$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - All Wishlist Items</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.btn{
    color: black;
    background-color: blueviolet;
}
.btn:hover{
    color: white;
    background-color: black;
}
</style>
</head>
<body>

<div class="container mt-4">
<h2>Wishlist Items</h2>

<?php if (mysqli_num_rows($res) == 0) { ?>

    <p>No wishlist items found.</p>

<?php } else { ?>

<table class="table table-bordered table-striped">
<tr class="table-dark">
    <th>User</th>
    <th>Product</th>
    <th>Image</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
    <td><?= $row['firstname']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><img src="images/<?= $row['image']; ?>" width="80"></td>
    <td>₹<?= $row['price']; ?></td>

    <td>
        <!-- EDIT BUTTON instead of Add to Cart -->
        <a href="wishlist_edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

        <!-- DELETE BUTTON -->
        <a href="wishlist_remove.php?id=<?= $row['product_id']; ?>&user=<?= $row['user_id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Remove this wishlist item?');">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

