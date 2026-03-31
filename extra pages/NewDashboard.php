<?php
session_start();
include "db1.php";

// COUNT TOTAL USERS
$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// COUNT TOTAL PRODUCTS
$products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// COUNT TOTAL ORDERS
$orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// PENDING ORDERS
$pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='Pending'")->fetchColumn();

// DELIVERED ORDERS
$delivered = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='Delivered'")->fetchColumn();

// RECENT ORDERS (FIXED NAME COLUMN)
$recentOrders = $pdo->query("
    SELECT 
        orders.id, 
        CONCAT(users.firstname, ' ', users.lastname) AS name,
        orders.total_amount, 
        orders.status, 
        orders.order_date
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .sidebar {
            width: 250px; height: 100vh;
            background: #343a40;
            position: fixed; top: 0; left: 0;
            padding-top: 20px;
        }
        .sidebar a {
            color:white; padding:12px; display:block;
        }
        .sidebar a:hover { background:#495057; }
        .content { margin-left:260px; padding:20px; }
        .card { border-radius:12px; }
        a{
            text-decoration: none;
        }
        .dropdown-item{
            color:black;
            background-color: #343a40;
        }
        .dropdown-item:hover{
            color: white;
        }
        .dropdown-menu{
             background-color: #343a40;
        }
        .btn btn-secondary dropdown-toggle{
            background-color: #313233; 
        }
        
    </style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center text-white mb-4">ADMIN PANEL</h4>
    <a href="NewDashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <!-- <a href="products.php"><i class="fa fa-box"></i> Products</a> -->
     <div class="dropdown">
      <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-box"></i> Products </a>
       <ul class="dropdown-menu">
       <li><a class="dropdown-item" href="addproduct.php">Add Product</a></li>
       <li><a class="dropdown-item" href="viewProduct.php">Manage Product</a></li>
     </ul>
     </div>
    <!-- <a href="add_category.php"><i class="fa fa-list"></i> Categories</a> -->
     <div class="dropdown">
      <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-list"></i> Categories </a>
       <ul class="dropdown-menu">
       <li><a class="dropdown-item" href="add_category.php">Add Categories</a></li>
       <li><a class="dropdown-item" href="View_Category.php">Manage Categories</a></li>
     </ul>
     </div>
      <div class="dropdown">
      <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-list"></i>Subcategories </a>
       <ul class="dropdown-menu">
       <li><a class="dropdown-item" href="add_subcategory.php">Add Subcategories</a></li>
       <li><a class="dropdown-item" href="View_subategory.php">Manage Subategories</a></li>
     </ul>
     </div>

    <a href="admin_users.php"><i class="fa fa-users"></i> Users</a>
    <a href="admin_orders.php"><i class="fa fa-shopping-cart"></i> Orders</a>
    <a href="admin_wishlist.php"><i class="fa fa-heart"></i> Wishlist</a>
    <a href="logout1.php"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<div class="content">

    <h2 class="mb-4">Dashboard Overview</h2>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card bg-primary text-white p-3">
                <h3><?= $users ?></h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white p-3">
                <h3><?= $products ?></h3>
                <p>Total Products</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark p-3">
                <h3><?= $orders ?></h3>
                <p>Total Orders</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white p-3">
                <h3><?= $pending ?></h3>
                <p>Pending Orders</p>
            </div>
        </div>

    </div>

    <br>

    <h4>Recent Orders</h4>
    <div class="card p-3 shadow">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($recentOrders as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td>₹<?= $row['total_amount'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['order_date'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>

        </table>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
