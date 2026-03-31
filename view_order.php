<?php
session_start();
include "db1.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: orders.php");
    exit;
}

$order_id = intval($_GET["id"]);
$user_id = intval($_SESSION["user_id"]);

// Fetch order
$order_sql = "SELECT * FROM orders1 WHERE id = $order_id AND user_id = $user_id";
$order_res = mysqli_query($conn, $order_sql);
if(mysqli_num_rows($order_res) == 0){
    echo "<script>alert('Order not found!'); window.location='orders.php';</script>";
    exit;
}
$order = mysqli_fetch_assoc($order_res);

// Fetch order items
$item_sql = "SELECT order_items.*, products.name, products.image 
             FROM order_items 
             JOIN products ON order_items.product_id = products.id 
             WHERE order_items.order_id = $order_id";
$item_res = mysqli_query($conn, $item_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order #<?= $order_id ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "header.php"; ?>
<div class="container">
    <h2>Order #<?= $order_id ?></h2>

    <h3>Order Information</h3>
    <p><strong>Total Amount:</strong> ₹<?= number_format($order['total_amount'], 2); ?></p>
    <p><strong>Date:</strong> <?= date("d-m-Y H:i", strtotime($order['created_at'])); ?></p>
    <p><strong>Status:</strong> <?= ucfirst($order['status']); ?></p>

    <h3>Billing Details</h3>
    <p><strong>Name:</strong> <?= $order['name']; ?></p>
    <p><strong>Email:</strong> <?= $order['email']; ?></p>
    <p><strong>Phone:</strong> <?= $order['phone']; ?></p>
    <p><strong>Address:</strong> <?= $order['address']; ?></p>
    <p><strong>City:</strong> <?= $order['city']; ?></p>
    <p><strong>Pincode:</strong> <?= $order['pincode']; ?></p>

    <h3>Items in this Order</h3>
    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        <?php while($item = mysqli_fetch_assoc($item_res)) { 
            $subtotal = $item['price'] * $item['quantity'];
        ?>
        <tr>
            <td><?= $item['name']; ?></td>
            <td><img src="images/<?= $item['image']; ?>" width="70"></td>
            <td>₹<?= number_format($item['price'], 2); ?></td>
            <td><?= $item['quantity']; ?></td>
            <td>₹<?= number_format($subtotal, 2); ?></td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="orders.php" class="btn">Back to Orders</a><br><br>
    <?php if ($order['status'] == 'pending') { ?>
                            <a href="confirm_order.php?order_id=<?= $order['id'] ?>" 
                               class="btn-view btn-sm">
                               Confirm Order
                            </a>
                        <?php } ?>
</div>
<?php include "footer.php"; ?>
</body>
</html>

