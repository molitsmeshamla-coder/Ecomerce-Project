<?php
session_start();
include "db1.php";

if (!isset($_SESSION['user_id'])) {
    // die("Please login first");
    header("Location:login.php");
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$sql = "
    SELECT 
        cart.id AS cart_id,
        cart.quantity,
        products.id AS product_id,
        products.name,
        products.price,
        products.image
    FROM cart
    INNER JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = $user_id
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn{
            background-color: blueviolet;
            color: black;
        }
        .btn:hover{
            background-color: black;
            color: white;
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">My Cart</h2>

    <?php if ($result->num_rows > 0): ?>

        <table class="table table-bordered table-hover bg-white">
            <thead class="table-primary">
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Total (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                $grand_total = 0;
                while ($row = $result->fetch_assoc()): 
                    $total = $row['price'] * $row['quantity'];
                    $grand_total += $total;
                ?>

                <tr>
                    <td><img src="images/<?php echo $row['image']; ?>" width="60"></td>

                    <td><?php echo $row['name']; ?></td>

                    <td><?php echo number_format($row['price'], 2); ?></td>

                    <td>
                        <a href="update_qty.php?id=<?php echo $row['cart_id']; ?>&action=dec"
                           class="btn btn-warning btn-sm">-</a>

                        <span class="mx-2"><?php echo $row['quantity']; ?></span>

                        <a href="update_qty.php?id=<?php echo $row['cart_id']; ?>&action=inc"
                           class="btn btn-success btn-sm">+</a>
                    </td>

                    <td><?php echo number_format($total, 2); ?></td>

                    <td>
                        <!-- UPDATE BUTTON
                        <a href="update_cart.php?id=<?= $row['cart_id']; ?>" 
                           class="btn btn-primary btn-sm">
                           <i class="fa fa-refresh"></i> Update
                        </a> -->

                        <!-- DELETE BUTTON -->
                        <a href="remove_cart.php?id=<?php echo $row['cart_id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Remove this item?');">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>

                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="text-end mt-3">
            <h4>Grand Total: ₹<?php echo number_format($grand_total, 2); ?></h4>
            <br>
            <a href="index.php" class="btn btn-primary btn-lg">
                Continue Shopping
            </a>

            <a href="checkout.php" class="btn btn-primary btn-lg">
                Proceed to Checkout
            </a>
        </div>

    <?php else: ?>

        <div class="alert alert-info">Your cart is empty.</div>

    <?php endif; ?>
</div>

</body>
</html>
