<?php
include "db1.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("No order ID provided!");
}

$order_id = intval($_GET['id']);
$user_id  = $_SESSION['user_id'];

// Verify that order belongs to logged-in user
$check = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id AND user_id=$user_id");

if (mysqli_num_rows($check) == 0) {
    die("Invalid order or no permission to delete.");
}

// DELETE order → order_items will auto-delete if FK ON DELETE CASCADE is enabled
mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id");

echo "<script>
        alert('Order deleted successfully!');
        window.location='orders.php';
      </script>";
?>
