<?php
include "auth.php";
include "db1.php";

if (!isset($_GET['id'])) {
    die("Category ID missing.");
}

$id = $_GET['id'];

// Check if products exist in this category
$check = $conn->query("SELECT * FROM products WHERE category_id='$id'");

if ($check->num_rows > 0) {
    echo "<script>alert('Cannot delete: Products are using this category!');window.location='view_category.php';</script>";
    exit;
}

// Delete category
$conn->query("DELETE FROM categories WHERE id='$id'");

echo "<script>alert('Category Deleted');window.location='view_category.php';</script>";
?>

