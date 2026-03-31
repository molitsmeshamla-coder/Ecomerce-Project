<?php
// include "auth.php";
include "db1.php";

if (!isset($_GET['id'])) {
    die("Product ID missing");
}

$id = $_GET['id'];

// Fetch product image
$res = $conn->query("SELECT image FROM products WHERE id='$id'");
$prod = $res->fetch_assoc();
$image = $prod['image'];

// Delete image file if exists
if (file_exists("images/" . $image)) {
    unlink("images/" . $image);
}

// Delete product
$conn->query("DELETE FROM products WHERE id='$id'");

echo "<script>alert('Product Deleted');window.location='view.php';</script>";
?>
