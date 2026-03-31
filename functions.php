<?php

// Fetch categories
function getCategories() {
    global $conn;
    $sql = "SELECT * FROM categories";
    return mysqli_query($conn, $sql);
}

// Fetch products
function getProducts($limit = 12) {
    global $conn;
    $sql = "SELECT * FROM products ORDER BY id DESC LIMIT $limit";
    return mysqli_query($conn, $sql);
}

// Fetch product by ID
function getProductById($id) {
    global $conn;
    $sql = "SELECT * FROM products WHERE id=$id";
    return mysqli_fetch_assoc(mysqli_query($conn, $sql));
}

// Add to cart
function addToCart($user_id, $product_id, $qty) {
    global $conn;

    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + $qty 
                             WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart(user_id, product_id, quantity) 
                             VALUES('$user_id', '$product_id', '$qty')");
    }
}

// Count cart items
function cartCount($uid) {
    global $conn;
    $sql = mysqli_query($conn, "SELECT SUM(quantity) AS total FROM cart WHERE user_id='$uid'");
    $row = mysqli_fetch_assoc($sql);
    return $row['total'] ?? 0;
}

// Search products
function searchProducts($keyword) {
    global $conn;
    $sql = "SELECT * FROM products 
            WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%'";
    return mysqli_query($conn, $sql);
}

?>
