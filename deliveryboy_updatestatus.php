<?php
session_start();
$boy_id   = $_SESSION['delivery_id'];
$order_id = $_POST['order_id'];
$status   = $_POST['status'];

$conn->query("UPDATE delivery_assignments 
              SET status='$status'
              WHERE order_id='$order_id' AND delivery_boy_id='$boy_id'");

$conn->query("UPDATE orders 
              SET delivery_status='$status'
              WHERE id='$order_id'");

header("location: delivery_dashboard.php");
?>