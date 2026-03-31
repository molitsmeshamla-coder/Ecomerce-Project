<?php
include "db1.php";

// Validate ID
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$wishlist_id = intval($_GET['id']);

// Fetch the wishlist item
$wish_sql = "
SELECT wishlist.*, users.firstname, products.name 
FROM wishlist
JOIN users ON wishlist.user_id = users.id
JOIN products ON wishlist.product_id = products.id
WHERE wishlist.id = $wishlist_id
LIMIT 1
";
$wish_res = mysqli_query($conn, $wish_sql);
$wish = mysqli_fetch_assoc($wish_res);

if (!$wish) {
    die("Wishlist item not found.");
}

// Fetch all users
$user_list = mysqli_query($conn, "SELECT id, firstname FROM users ORDER BY firstname ASC");

// Fetch all products
$product_list = mysqli_query($conn, "SELECT id, name FROM products ORDER BY name ASC");

// UPDATE LOGIC
if (isset($_POST['update'])) {

    $user_id = intval($_POST['user_id']);
    $product_id = intval($_POST['product_id']);

    $update_sql = "
        UPDATE wishlist 
        SET user_id = $user_id, product_id = $product_id
        WHERE id = $wishlist_id
    ";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: admin_wishlist.php?msg=updated");
        exit;
    } else {
        echo "Error updating wishlist.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Wishlist Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<div class="container mt-4">
    <h2>Edit Wishlist Item</h2>

    <form method="post" class="card p-4 shadow">

        <!-- Select User -->
        <div class="mb-3">
            <label class="form-label">User</label>
            <select name="user_id" class="form-select" required>
                <?php while ($u = mysqli_fetch_assoc($user_list)) { ?>
                    <option value="<?= $u['id']; ?>" <?= ($u['id'] == $wish['user_id']) ? 'selected' : '' ?>>
                        <?= $u['firstname']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Select Product -->
        <div class="mb-3">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-select" required>
                <?php while ($p = mysqli_fetch_assoc($product_list)) { ?>
                    <option value="<?= $p['id']; ?>" <?= ($p['id'] == $wish['product_id']) ? 'selected' : '' ?>>
                        <?= $p['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Wishlist</button>
        <a href="admin_wishlist.php" class="btn btn-secondary">Cancel</a>

    </form>
</div>

</body>
</html>
