<?php
session_start();
include "db1.php";

$user_id = $_SESSION['user_id'] ?? 1; // use 1 for testing if not logged in

$sql = "SELECT cart.*, products.name, products.price, products.image 
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = $user_id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
.btn{color: black;background-color: blueviolet;}
.btn:hover{color:white;background-color: black;}
</style>
</head>
<body>
  <h2>Your Cart</h2>

<?php if($result->num_rows == 0){ ?>
    <p>Your cart is empty!</p>
<?php } else { ?>
<table class="table" border="1">
<tr>
    <th>Image</th><th>Name</th><th>Price</th><th>Quantity</th><th>Total</th><th>Action</th>
</tr>
<?php 
$grand_total = 0;
while($item = $result->fetch_assoc()){
    $total = $item['price'] * $item['quantity'];
    $grand_total += $total;
?>
<tr>
    <td><img src="images/<?= $item['image']; ?>" width="70"></td>
    <td><?= $item['name']; ?></td>
    <td><?= $item['price']; ?></td>
    <td><?= $item['quantity']; ?></td>
    <td><?= $total; ?></td>
    <td> <a href="update_cart.php?id=<?= $item['id'] ?>" class="btn">Update</a></td>
    <td><a href="remove_cart.php?id=<?= $item['id']; ?>" class="btn">Remove</a></td>
</tr>
<?php } ?>
<tr>
    <td colspan="4" align="right">Grand Total:</td>
    <td><?= $grand_total; ?></td>
    <td></td>
</tr>
</table>
<?php } ?>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
</body>
</html>
