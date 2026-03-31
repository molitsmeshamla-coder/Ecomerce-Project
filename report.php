<?php
include "db1.php";  // DB Connection

// Total users
$total_users = $conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc()['cnt'];

// Total products
$total_products = $conn->query("SELECT COUNT(*) AS cnt FROM products")->fetch_assoc()['cnt'];

// Total orders
$total_orders = $conn->query("SELECT COUNT(*) AS cnt FROM orders")->fetch_assoc()['cnt'];

// Pending orders
$pending_orders = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE status='Pending'")->fetch_assoc()['cnt'];

// Delivered orders
$delivered_orders = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE status='Delivered'")->fetch_assoc()['cnt'];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        .dashboard-card {
            padding: 25px;
            border-radius: 12px;
            color: #fff;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
        }

        .card-title {
            font-size: 20px;
            font-weight: bold;
        }

        .card-number {
            font-size: 40px;
            font-weight: 700;
        }

        .bg1 { background: #007bff; }   /* blue */
        .bg2 { background: #17a2b8; }   /* cyan */
        .bg3 { background: #28a745; }   /* green */
        .bg4 { background: #ffc107; }   /* yellow */
        .bg5 { background: #dc3545; }   /* red */

        body {
            background: #f3f4f6;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 fw-bold">📊 Admin Dashboard</h2>

    <div class="row g-4">

        <!-- Total Users -->
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card bg1">
                <div class="card-title">Total Users</div>
                <div class="card-number"><?= $total_users ?></div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card bg2">
                <div class="card-title">Total Products</div>
                <div class="card-number"><?= $total_products ?></div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card bg3">
                <div class="card-title">Total Orders</div>
                <div class="card-number"><?= $total_orders ?></div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card bg4">
                <div class="card-title">Pending Orders</div>
                <div class="card-number"><?= $pending_orders ?></div>
            </div>
        </div>

        <!-- Delivered Orders -->
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card bg5">
                <div class="card-title">Delivered Orders</div>
                <div class="card-number"><?= $delivered_orders ?></div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
