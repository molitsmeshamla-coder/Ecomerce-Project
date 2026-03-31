<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['order_id'])) {
    echo "Invalid Request!";
    exit;
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$order = $conn->query("SELECT * FROM orders1 WHERE id=$order_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Card Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .card-box {
            max-width: 450px;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
        }
        .btn-pay {
            background: blueviolet;
            color: white;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
        }
        .btn-pay:hover {
            background: black;
        }
        h3 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="card-box">
    <h3>Card Payment</h3>

    <p><b>Order ID:</b> <?= $order['id'] ?></p>
    <p><b>Total:</b> ₹<?= number_format($order['total_amount'], 2) ?></p>

    <hr>

    <form action="payment_process.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
        <input type="hidden" name="payment_method" value="Card">

        <div class="mb-3">
            <label class="form-label">Card Holder Name</label>
            <input type="text" name="card_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Card Number</label>
            <input type="text" name="card_number" maxlength="16" class="form-control" required>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Expiry Month</label>
                <input type="text" name="exp_month" maxlength="2" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Expiry Year</label>
                <input type="text" name="exp_year" maxlength="4" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">CVV</label>
            <input type="password" name="cvv" maxlength="3" class="form-control" required>
        </div>

        <button type="submit" class="btn-pay">Pay Securely</button>
    </form>
</div>

</body>
</html>
