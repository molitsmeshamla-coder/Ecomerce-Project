<?php
session_start();
include "db1.php";

// OPTIONAL: Require admin login
// if (!isset($_SESSION["admin_id"])) {
//     header("Location: admin_login.php");
//     exit;
// }

// Stock alert threshold (default = 10)
$limit = $_GET['limit'] ?? 10;

// Fetch products where stock < limit
$sql = "SELECT id, name, price, stock, image FROM products WHERE stock < $limit ORDER BY stock ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock Alert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2 class="text-center mb-4">⚠️ Low Stock Alert</h2>

<!-- Filter for threshold -->
<form class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Alert when stock is below:</label>
        <input type="number" name="limit" class="form-control" value="<?= $limit ?>" min="1">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary w-100">Update</button>
    </div>
</form>

<!-- Stock Table -->
<div class="card shadow">
    <div class="card-header bg-danger text-white">
        <h4>Products Low in Stock</h4>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Product Image</th>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price (₹)</th>
                    <th>Available Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($p = $result->fetch_assoc()): ?>
                    <tr class="<?= ($p['stock'] <= 3) ? 'table-danger' : 'table-warning' ?>">
                        <td>
                            <img src="images/<?= htmlspecialchars($p['image']) ?>"
                                 width="60" height="60" style="object-fit:cover;">
                        </td>
                        <td><?= $p['id'] ?></td>
                        <td><?= $p['name'] ?></td>
                        <td>₹<?= number_format($p['price'], 2) ?></td>
                        <td><strong><?= $p['stock'] ?></strong></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No low-stock products.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
