<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 0;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Cart ID missing");
}

$cart_id = intval($_GET['id']);

// FETCH CURRENT QUANTITY
$sql = "SELECT quantity FROM cart WHERE id=$cart_id AND user_id=$user_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Cart item not found");
}

$row = $result->fetch_assoc();
$current_qty = $row['quantity'];

// UPDATE QUANTITY: Increase by +1 (you can change this logic)
$new_qty = $current_qty + 1;

$update_sql = "UPDATE cart SET quantity=$new_qty WHERE id=$cart_id AND user_id=$user_id";

if ($conn->query($update_sql)) {
    header("Location: cart_view.php");
    exit;
} else {
    echo "Update failed: " . $conn->error;
}
?>


