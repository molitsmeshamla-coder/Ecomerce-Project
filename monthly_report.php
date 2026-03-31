<?php
session_start();
include "db1.php";

// OPTIONAL: Require admin login
// if (!isset($_SESSION["admin_id"])) {
//     header("Location: admin_login.php");
//     exit;
// }

// Default: current month & year
$month = $_GET['month'] ?? date("m");
$year  = $_GET['year'] ?? date("Y");

// Fetch summary
$sql = "
    SELECT 
        COUNT(*) AS total_orders,
        SUM(total_amount) AS total_sales,
        SUM(quantity) AS total_products
    FROM orders1
    WHERE MONTH(created_at) = '$month' AND YEAR(created_at) = '$year'
";
$summary = $conn->query($sql)->fetch_assoc();

// Fetch detailed orders
$orders_sql = "
    SELECT id, user_id, total_amount, quantity, created_at
    FROM orders1
    WHERE MONTH(created_at) = '$month' AND YEAR(created_at) = '$year'
    ORDER BY created_at DESC
";
$orders = $conn->query($orders_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monthly Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2 class="text-center mb-4">📊 Monthly Report (E-Commerce)</h2>

<!-- Filter Form -->
<form class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Select Month</label>
        <select name="month" class="form-select">
            <?php 
            for ($m = 1; $m <= 12; $m++) {
                $selected = ($month == $m) ? "selected" : "";
                echo "<option value='$m' $selected>".date("F", mktime(0,0,0,$m,1))."</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Select Year</label>
        <select name="year" class="form-select">
            <?php 
            for ($y = date("Y"); $y >= 2020; $y--) {
                $selected = ($year == $y) ? "selected" : "";
                echo "<option value='$y' $selected>$y</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary w-100">Filter Report</button>
    </div>
</form>

<!-- Summary Cards -->
<div class="row text-center mb-4">
    <div class="col-md-4">
        <div class="p-3 bg-warning text-dark rounded shadow">
            <h4>Total Orders</h4>
            <h2><?= $summary['total_orders'] ?? 0 ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-3 bg-success text-white rounded shadow">
            <h4>Total Sales</h4>
            <h2>₹<?= number_format($summary['total_sales'] ?? 0, 2) ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-3 bg-info text-white rounded shadow">
            <h4>Products Sold</h4>
            <h2><?= $summary['total_products'] ?? 0 ?></h2>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header bg-dark text-white">
        <h4>Order Details</h4>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Total Amount</th>
                    <th>Total Qty</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders->num_rows > 0): ?>
                    <?php while($o = $orders->fetch_assoc()): ?>
                        <tr>
                            <td><?= $o['id'] ?></td>
                            <td><?= $o['user_id'] ?></td>
                            <td>₹<?= number_format($o['total_amount'], 2) ?></td>
                            <td><?= $o['total_qty'] ?></td>
                            <td><?= date("Y-m-d H:i A", strtotime($o['created_at'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No orders found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
