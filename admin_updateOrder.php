<?php
include "db1.php";

if (!isset($_GET['id'])) { header("Location: orders.php"); exit; }
$order_id = intval($_GET['id']);

$order = $conn->query("SELECT * FROM orders1 WHERE id=$order_id")->fetch_assoc();

$msg = "";

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders1 SET status='$status' WHERE id=$order_id");
    $msg = "Order status updated!";
    $order['status'] = $status;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Order</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update Order #<?= $order_id ?></h2>
<p style="color:green;"><?= $msg ?></p>

<form method="POST" class="form-box">
<label>Status</label>
<select name="status">
    <option value="Pending" <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
    <option value="Shipped" <?= $order['status']=='Shipped'?'selected':'' ?>>Shipped</option>
    <option value="Delivered" <?= $order['status']=='Delivered'?'selected':'' ?>>Delivered</option>
</select>
<button name="update">Update Status</button>
</form>

<a href="orders.php">Back to Orders</a>

</body>
</html>
