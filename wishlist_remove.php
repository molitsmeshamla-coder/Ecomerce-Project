<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: wishlist.php");
    exit;
}

$product_id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");

header("Location: wishlist.php");
?>

