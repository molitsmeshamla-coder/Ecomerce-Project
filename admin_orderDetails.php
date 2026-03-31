<?php
include "auth.php";
include "db1.php";

if (!isset($_GET['id'])) { header("Location: orders.php"); exit; }
$order_id = intval($_GET['id']);

$order = $conn->query("SELECT orders.1*, users.name AS user_name, users.email 
                       FROM orders 
                       LEFT JOIN users ON orders1.user_id = users.id
                       WHERE orders1.id=$order_id")->fetch_assoc();

$items = $conn->query("SELECT order_items.*, products.name, products.price 
                       FROM order_items 
                       JOIN products ON order_items.product_id = products.id 
                       WHERE order_id=$order_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order #<?= $order_id ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Order #<?= $order_id ?></h2>
<p><strong>User:</strong> <?= $order['name']; ?> (<?= $order['email']; ?>)</p>
<p><strong>Total:</strong> ₹<?= $order['total_amount']; ?></p>
<p><strong>Status:</strong> <?= $order['status']; ?></p>
<p><strong>Date:</strong> <?= $order['created_at']; ?></p>

<h3>Items</h3>
<table border="1" cellpadding="10" width="100%">
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>
<?php while($item = $items->fetch_assoc()) { ?>
<tr>
    <td><?= $item['name']; ?></td>
    <td>₹<?= $item['price']; ?></td>
    <td><?= $item['qty']; ?></td>
    <td>₹<?= $item['price']*$item['qty']; ?></td>
</tr>
<?php } ?>
</table>

<a href="orders.php">Back to Orders</a>

</body>
</html>
