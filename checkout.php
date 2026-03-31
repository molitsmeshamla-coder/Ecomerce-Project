
<?php
session_start();
include "db1.php";

// TEMP USER
$user_id = $_SESSION['user_id'] ?? 1;
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
}

.checkout-container {
    padding: 40px;
    max-width: 900px;
    margin: auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    margin-top: 40px;
}
.btn{
    background-color: blueviolet;
}
.btn:hover{
    background-color: black;
    color:white;
}
a{text-decoration: none;
color:black;}
</style>

</head>
<body>

<!-- REMOVE ANY FULL-SCREEN BANNERS THAT COVER CONTENT -->
<div style="height:20px;"></div>

<div class="checkout-container">
    <h2 class="text-center mb-4">Checkout</h2>

    <h4>Billing Details</h4>
    <form action="place_order.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" required class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" required class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" required class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" required class="form-control"></textarea>
        </div>
           
        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" required class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Pin <Code></Code></label>
            <input type="number" name="pincode" required class="form-control">
        </div>

        <!-- <button type="submit" class="btn w-100"><a href="place_order.php">Place Order</a></button> -->
         <button type="submit" class="btn w-100">Place Order</button><br>


    </form>
</div>

</body>
</html>

