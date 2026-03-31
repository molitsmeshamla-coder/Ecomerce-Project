<?php
session_start();
include "db1.php";

$user_id = $_SESSION['user_id'] ?? 1;

$sql = "SELECT cart.*, products.name, products.price, products.image
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = $user_id";

$result = $conn->query($sql);
?>

<h2>Your Cart</h2>

<?php if($result->num_rows == 0){ ?>
    <p>Your cart is empty!</p>
<?php } else { ?>
<table border="1" cellpadding="10">
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php 
$grand_total = 0;

while($row = $result->fetch_assoc()):
    $total = $row['price'] * $row['quantity'];
    $grand_total += $total;
?>
<tr>
    <td><img src="<?= $row['image'] ?>" width="80"></td>
    <td><?= $row['name'] ?></td>
    <td>₹<?= $row['price'] ?></td>

    <td><?= $row['quantity'] ?></td>

    <td>₹<?= $total ?></td>

    <td>
        <a href="remove_item.php?id=<?= $row['id'] ?>">Remove</a>
    </td>
</tr>
<?php endwhile; ?>

<tr>
    <td colspan="4" align="right"><strong>Grand Total:</strong></td>
    <td>₹<?= $grand_total ?></td>
</tr>
</table>

<?php } ?>
