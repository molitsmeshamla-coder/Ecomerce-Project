<?php
session_start();
include "db1.php";

// ADD or UPDATE DISCOUNT
if (isset($_POST['save_discount'])) {
    $id = intval($_POST['product_id']);
    $discount = intval($_POST['discount']);

    $sql = "UPDATE products SET discount = $discount WHERE id = $id";
    $conn->query($sql);

    header("Location: manage_discount.php?msg=updated");
    exit;
}

// DELETE DISCOUNT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("UPDATE products SET discount = 0 WHERE id = $id");
    header("Location: manage_discount.php?msg=deleted");
    exit;
}

// Fetch products
$products = $conn->query("SELECT id, name, price, discount, stock, image FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Discounts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h2 class="text-center mb-4">🏷️ Manage Discounts</h2>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success"><?= ucfirst($_GET['msg']) ?> Successfully!</div>
<?php endif; ?>

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h4>All Products</h4>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Discount (%)</th>
                    <th>Final Price</th>
                    <th>Stock</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>

                <?php while($p = $products->fetch_assoc()): 
                    $final = $p['price'] - ($p['price'] * ($p['discount']/100));
                ?>
                <tr>
                    <td><img src="images/<?= $p['image'] ?>" width="60" height="60" style="object-fit:cover"></td>
                    <td><?= $p['name'] ?></td>

                    <td>₹<?= number_format($p['price'], 2) ?></td>

                    <td>
                        <form method="post" class="d-flex">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="number" name="discount" value="<?= $p['discount'] ?>" min="0" max="90" class="form-control w-50 me-2">
                            <button name="save_discount" class="btn btn-success btn-sm">Save</button>
                        </form>
                    </td>

                    <td><strong>₹<?= number_format($final, 2) ?></strong></td>

                    <td><?= $p['stock'] ?></td>

                    <td>
                        <?php if ($p['discount'] > 0): ?>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Remove</a>
                        <?php else: ?>
                        <span class="text-muted">No Discount</span>
                        <?php endif; ?>
                    </td>

                </tr>
                <?php endwhile; ?>

            </tbody>
        </table>

    </div>
</div>

</body>
</html>
