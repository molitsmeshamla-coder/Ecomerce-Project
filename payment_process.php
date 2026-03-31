<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['order_id']) || !isset($_POST['payment_method'])) {
    echo "Invalid Request!";
    exit;
}

$order_id = intval($_POST['order_id']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
$user_id = $_SESSION['user_id'];

// Update order
$sql = "UPDATE orders1 
        SET status='paid', payment_method='$payment_method' 
        WHERE id=$order_id AND user_id=$user_id";

if (mysqli_query($conn, $sql)) {
    // header("Location: payment_success.php?order_id=$order_id");
    header("Location: payment_slip.php?order_id=$order_id");

    exit;
} else {
    echo "Error updating payment!";
}
