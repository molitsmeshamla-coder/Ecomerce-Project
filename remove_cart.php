<?php
session_start();
include "db1.php";

if (isset($_GET['id'])) {
    $cart_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM cart WHERE id=$cart_id AND user_id=$user_id";
    $conn->query($sql);
}

header("Location: cart_view.php");
exit;
?>
