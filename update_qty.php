<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) exit;

$cart_id = intval($_GET['id']);
$action = $_GET['action'];

$sql = "SELECT quantity FROM cart WHERE id = $cart_id";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
$qty = $row['quantity'];

if ($action == "inc") {
    $qty++;
} elseif ($action == "dec" && $qty > 1) {
    $qty--;
}

$conn->query("UPDATE cart SET quantity = $qty WHERE id = $cart_id");

header("Location: cart_view.php");
exit;
?>
