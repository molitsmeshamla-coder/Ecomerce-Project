<?php
// session_start();
include "db1.php";  // database connection

// TEMP user id
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}

$user_id = intval($_SESSION['user_id']);

// --- CHECK PRODUCT ID IN URL ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ERROR: Product ID missing in URL.");
}

$product_id = intval($_GET['id']);

// --- CHECK IF PRODUCT EXISTS ---
$checkProduct = $conn->query("SELECT id FROM products WHERE id = $product_id");

if ($checkProduct->num_rows == 0) {
    die("❌ ERROR: Product does not exist in products table.");
}

// --- CHECK IF USER ALREADY HAS THIS PRODUCT IN CART ---
$checkCart = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

if ($checkCart->num_rows > 0) {
    // product already in cart → update quantity
    $conn->query("
        UPDATE cart 
        SET quantity = quantity + 1 
        WHERE user_id = $user_id AND product_id = $product_id
    ");
} else {
    // product not in cart → insert new row
    $conn->query("
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES ($user_id, $product_id, 1)
    ");
}

// --- REDIRECT ---
header("Location: cart_view.php");
exit;
?>



