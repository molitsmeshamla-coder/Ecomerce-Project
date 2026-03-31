<?php
session_start();
include "db1.php";

// user must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['order_id'])) {
    echo "<script>alert('Invalid Order!'); window.location='orders.php';</script>";
    exit;
}

$order_id = intval($_GET['order_id']);
$user_id = intval($_SESSION['user_id']);

// Update order status
$sql = "UPDATE orders1 SET status='confirmed' 
        WHERE id=$order_id AND user_id=$user_id";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Order confirmed successfully!');
            window.location='payment.php?order_id=$order_id';
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

