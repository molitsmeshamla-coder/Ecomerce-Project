<?php
session_start();
include "db1.php";  // database connection

// TEMP user id for testing if login not done
if(!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}

$user_id = $_SESSION['user_id'];

// Check product id
if(!isset($_GET['id']) || empty($_GET['id'])) {
    die("No product id received");
}

$product_id = intval($_GET['id']);

// Check if item already exists
$sql = "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id";
$result = $conn->query($sql);

if($result->num_rows > 0) {
    // Update quantity
    $conn->query("UPDATE cart SET quantity = quantity + 1 
                  WHERE user_id=$user_id AND product_id=$product_id");
} else {
    // Insert new row
    $conn->query("INSERT INTO cart (user_id, product_id, quantity)
                  VALUES ($user_id, $product_id, 1)");
}

// Redirect to cart view
header("Location: cart_view.php");
exit;
?>
