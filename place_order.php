<?php
session_start();
include "db1.php";

// USER MUST BE LOGGED IN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// ENSURE POST DATA WAS RECEIVED
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Invalid Access!'); window.location='checkout.php';</script>";
    exit;
}

$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$pincode = mysqli_real_escape_string($conn, $_POST['pincode']);

// 🔥 Save billing details for future pages (optional but useful)
$_SESSION['billing'] = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'address' => $address,
    'city' => $city,
    'pincode' => $pincode
];

// Fetch cart items
$cart_sql = "SELECT cart.*, products.price 
             FROM cart 
             JOIN products ON cart.product_id = products.id 
             WHERE cart.user_id = $user_id";

$cart_res = mysqli_query($conn, $cart_sql);

if (mysqli_num_rows($cart_res) == 0) {
    echo "<script>alert('Your cart is empty!'); window.location='cart_view.php';</script>";
    exit;
}

// Calculate grand total
$grand_total = 0;
$cart_items = [];
while ($row = mysqli_fetch_assoc($cart_res)) {
    $subtotal = $row['price'] * $row['quantity'];
    $grand_total += $subtotal;
    $cart_items[] = $row;
}

// Insert order
$order_sql = "INSERT INTO orders1 
    (user_id, total_amount, name, email, phone, address, city, pincode, status, created_at)
    VALUES ($user_id, $grand_total, '$name', '$email', '$phone', '$address', '$city', '$pincode', 'pending', NOW())";

if (mysqli_query($conn, $order_sql)) {
    $order_id = mysqli_insert_id($conn);

    // Insert items into order_items
    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $price = $item['price'];
        $quantity = $item['quantity'];

        $item_sql = "INSERT INTO order_items (order_id, product_id, price, quantity) 
                     VALUES ($order_id, $product_id, $price, $quantity)";
        mysqli_query($conn, $item_sql);
    }

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

    echo "<script>alert('Order placed successfully!'); window.location='orders.php';</script>";
    exit;

} else {
    echo "Error: " . mysqli_error($conn);
}
?>
