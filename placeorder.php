<?php
session_start();
include "db1.php";

// User must be logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Get POST data from checkout form
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$pincode = mysqli_real_escape_string($conn, $_POST['pincode']);

// Calculate grand total from cart
$cart_sql = "SELECT cart.*, products.price FROM cart 
             JOIN products ON cart.product_id = products.id 
             WHERE cart.user_id = $user_id";

$cart_res = mysqli_query($conn, $cart_sql);

$grand_total = 0;
while($row = mysqli_fetch_assoc($cart_res)){
    $grand_total += $row['price'] * $row['quantity'];
}

// if($grand_total == 0){
//     echo "<script>alert('Cart is empty!'); window.location='cart_view.php';</script>";
//     exit;
// }

// Insert into orders1
$order_sql = "INSERT INTO orders1 (user_id, total_amount, name, email, phone, address, city, pincode, status, created_at)
              VALUES ($user_id, $grand_total, '$name', '$email', '$phone', '$address', '$city', '$pincode', 'pending', NOW())";

if(mysqli_query($conn, $order_sql)){
    $order_id = mysqli_insert_id($conn); // get last inserted order ID

    // Insert cart items into order_items
    $cart_res = mysqli_query($conn, $cart_sql); // fetch again
    while($row = mysqli_fetch_assoc($cart_res)){
        $product_id = $row['product_id'];
        $quantity = $row['quantity'];
        $price = $row['price'];

        $item_sql = "INSERT INTO order_items (order_id, product_id, price, quantity) 
                     VALUES ($order_id, $product_id, $price, $quantity)";
        mysqli_query($conn, $item_sql);
    }

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

    echo "<script>alert('Order placed successfully!'); window.location='orders.php';</script>";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>
