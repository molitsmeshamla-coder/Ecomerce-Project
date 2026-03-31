<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Check order_id
if (!isset($_GET['order_id'])) {
    echo "Invalid Request!";
    exit;
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$sql = "SELECT * FROM orders1 WHERE id = $order_id AND user_id = $user_id";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) == 0) {
    echo "No such order found!";
    exit;
}

$order = mysqli_fetch_assoc($res);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .payment-box {
            width: 500px;
            margin: 40px auto;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
        }
        h2 { text-align: center; }
        .btn-pay {
            width: 100%;
            padding: 10px;
            background: blueviolet;
            color: #fff;
            border: none;
            border-radius: 5px;
        }
        .btn-pay:hover {
            background: black;
            color: white;
        }
        label { font-weight: bold; }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="payment-box">
    <h2>Order Payment</h2>

    <p><b>Order ID:</b> <?= $order['id']; ?></p>
    <p><b>Total Amount:</b> ₹<?= number_format($order['total_amount'], 2); ?></p>
    <p><b>Status:</b> <?= ucfirst($order['status']); ?></p>

    <form action="payment_process.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order['id']; ?>">

        <label>Select Payment Method:</label><br><br>

        <!-- <input type="radio" name="payment_method" value="COD" required> Cash on Delivery (COD) <br><br>
         <input type="radio" name="payment_method" value="Card"> Credit/Debit Card <br><br>
         <a href="card_payment.php?order_id=<?= $order['id'] ?>">Pay using Card</a><br><br>

        <input type="radio" name="payment_method" value="UPI"> UPI (GPay/PhonePe) <br><br> -->
        <label>
    <input type="radio" name="payment_method" value="COD" required>
    Cash on Delivery (COD)
</label><br><br>

<label>
    <input type="radio" name="payment_method" value="UPI">
    UPI (GPay / PhonePe)
</label><br><br>

<label>
    <input type="radio" name="payment_method" value="Card" onclick="goToCardPayment()">
    Credit / Debit Card
</label>

<script>
function goToCardPayment() {
    const orderId = <?= $order['id'] ?>;
    window.location.href = "card_payment.php?order_id=" + orderId;
}
</script>

<br><br>


        <button type="submit" class="btn-pay">Pay Now</button>
    </form>
</div>

<?php include "footer.php"; ?>

</body>
</html>
