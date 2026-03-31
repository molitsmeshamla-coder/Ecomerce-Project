<?php
session_start();
include "db1.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION["user_id"]);

$sql = "SELECT * FROM orders1 WHERE user_id = $user_id ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Orders</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .orders-table th, .orders-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .orders-table th {
            background-color: #f2f2f2;
        }
        .btn-view {
            padding: 6px 14px;
            background: blueviolet;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-view:hover {
            background: black;
            color:white;
        }
    </style>
</head>
<body>
<?php include "header.php"; ?>
<div class="container">
    <h2>Your Orders</h2>
    <?php if(mysqli_num_rows($res) == 0) { ?>
        <p>You have no orders yet.</p>
    <?php } else { ?>
        <table class="orders-table">
            <tr>
                <th>Order ID</th>
                <th>Total Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($order = mysqli_fetch_assoc($res)) { ?>
                <tr>
                    <td>#<?= $order['id']; ?></td>
                    <td>₹<?= number_format($order['total_amount'], 2); ?></td>
                    <td><?= date("d-m-Y H:i", strtotime($order['created_at'])); ?></td>
                    <td><?= ucfirst($order['status']); ?></td>
                    <td>
                        <a href="view_order.php?id=<?= $order['id']; ?>" class="btn-view">View</a>

                        <?php if ($order['status'] == 'pending') { ?>
                            <a href="confirm_order.php?order_id=<?= $order['id'] ?>" 
                               class="btn-view btn-sm">
                               Confirm Order
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
       
    <?php } ?>
    <br><br>
</div>
<?php include "footer.php"; ?>
</body>
</html>
