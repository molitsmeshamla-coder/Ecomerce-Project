<?php
session_start();
include "db1.php";

// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit;
// }

$user_id = $_SESSION['user_id'];

if (!isset($_GET['order_id'])) {
    echo "Invalid Request!";
    exit;
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$order = $conn->query("SELECT * FROM orders1 WHERE id=$order_id AND user_id=$user_id")->fetch_assoc();

if (!$order) {
    echo "Order not found!";
    exit;
}

// Fetch items from order_items table (if you have)
$items = $conn->query("SELECT oi.*, p.name 
                       FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = $order_id");

// Fetch user billing details (if stored)
$billing = [
    "name" => $order['name'] ?? "Not Provided",
    "phone" => $order['phone'] ?? "Not Provided",
    "email" => $order['email'] ?? "Not Provided",
    "address" => $order['address'] ?? "Not Provided"
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Slip</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .slip-box {
            max-width: 700px;
            margin: 30px auto;
            padding: 25px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
        }
        .print-btn {
            background: blueviolet;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 6px;
            width: 100%;
        }
        .print-btn:hover {
            background: black;
            color: white;
        }
        @media print {
            .print-btn, .back-btn { display: none; }
            body { background: white !important; }
        }
    </style>

</head>
<body>

<div class="slip-box">
    
    <h2 class="title">Payment Slip</h2>
    <hr>

    <h5><b>Order Details</b></h5>
    <p><b>Order ID:</b> <?= $order['id'] ?></p>
    <p><b>Date:</b> <?= $order['created_at'] ?></p>
    <p><b>Status:</b> <?= ucfirst($order['status']) ?></p>
    <p><b>Payment Method:</b> <?= $order['payment_method'] ?></p>

    <hr>

    <h5><b>Billing Details</b></h5>
    <p><b>Name:</b> <?= $billing['name'] ?></p>
    <p><b>Phone:</b> <?= $billing['phone'] ?></p>
    <p><b>Email:</b> <?= $billing['email'] ?></p>
    <p><b>Address:</b> <?= $billing['address'] ?></p>

    <hr>

    <h5><b>Items Purchased</b></h5>
    <table class="table table-bordered">
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price (₹)</th>
            <th>Total (₹)</th>
        </tr>

        <?php 
        $grand_total = 0;
        while ($item = $items->fetch_assoc()) { 
            $total = $item['price'] * $item['quantity'];
            $grand_total += $total;
        ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= $item['price'] ?></td>
            <td><?= $total ?></td>
        </tr>
        <?php } ?>
    </table>

    <h4 class="text-end"><b>Grand Total: ₹<?= number_format($grand_total, 2) ?></b></h4>

    <hr>

    <button class="print-btn" onclick="window.print()">Print Slip</button>

    <br><br>

    <a href="orders.php" class="btn btn-secondary back-btn w-100">Back to Orders</a>

</div>

</body>
</html>
