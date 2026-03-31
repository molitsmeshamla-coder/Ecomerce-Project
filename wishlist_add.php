<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// MUST MATCH THE LINK PARAMETER
if (!isset($_GET['product_id'])) {
    die("Error: product_id missing in URL");
}

$product_id = intval($_GET['product_id']);

// Check if already in wishlist
$check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "INSERT INTO wishlist(user_id, product_id) VALUES($user_id, $product_id)");
}

// Redirect back to product page safely
header("Location:wishlist.php?id=" . $product_id);
exit;
?>

