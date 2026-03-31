<?php
session_start();
include "db1.php";

$cart = $_SESSION['cart'] ?? [];

// if (empty($cart)) {
//     echo "Your cart is empty!";
//     exit;
// }

?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
.btn{
    color:black;
    background:blueviolet;
}
.btn:hover{
    color:white;
    background:blueviolet;
}
    </style>
</head>
<body>

<h2>Checkout</h2>

<form action="place_order.php" method="POST">

<h3>Shipping Details</h3>

<label>Name:</label>
<input type="text" name="name" required><br><br>

<label>Email:</label>
<input type="email" name="email" required><br><br>

<label>Phone:</label>
<input type="text" name="phone" required><br><br>

<label>Address:</label>
<textarea name="address" required></textarea><br><br>

<label>City:</label>
<input type="text" name="city" required><br><br>

<label>Pincode:</label>
<input type="text" name="pincode" required><br><br>

<br><br>
<button type="submit" class="btn"><a href="place_order.php">Place Order</a></button>

</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
