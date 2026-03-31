<?php
include "db1.php";

// Fetch all products
$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f1f1;
        }
        .sidebar {
            /* height: 100vh; */
            background: black;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            margin: 8px 0;
            background: black;
            color: white;
            font-size: 16px;
            text-decoration: none;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: blueviolet;
        }
        .product-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            margin-bottom: 25px;
        }
        .product-card img {
            width: 100%;
            height: 150px;
            object-fit: contain;
        }
        .edit-btn {
            background:blueviolet;
            border: none;
            padding: 6px 14px;
            color: black;
            text-decoration: none;
        }
        .delete-btn {
            background:blueviolet ;
            border: none;
            padding: 6px 14px;
            color: black;
            text-decoration: none;
        }
        .btn{
            background-color: blueviolet;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- LEFT SIDEBAR -->
        <div class="col-md-2 sidebar">

            <h4 class="text-center text-white">Admin Module</h4><br>

            <a href="dashboard.php">Dashboard</a>
            <a href="carouselupload.php">Manage Image</a>
            <a href ="ViewProduct.php">Manage Products</a>
            <a href="view_category.php">Manage Categories and Subcategories</a>
            <a href="admin_users.php">Mangae Users</a>
            <a href="admin_orders.php">Manage Orders </a>
             <a href="admin_wishlist.php">Manage Wishlist</a>
            <a href="manage_discount.php">Manage Offers / Discounts</a>
            <a href="stock_alert.php">View Stock Alerts</a>
            <a href="report.php">View Reports</a>
             <a href="logout1.php">Logout</a>

        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-md-10 p-4">

            <h2 class="text-center mb-3">Product Management</h2>
<!-- 
            <div class="text-center mb-4">
                <a href="addproduct.php" class="btn ">Add Product</a>
            </div> -->

            <div class="row">

                <?php while($p = $products->fetch_assoc()) { ?>

                <div class="col-md-4">
                    <div class="product-card">

                        <img src="images/<?php echo $p['image']; ?>" alt="Product Image">

                        <h5 class="mt-2 text-center"><?php echo $p['name']; ?></h5>

                        <p><strong>Price:</strong> <?php echo $p['price']; ?></p>
                        <p><strong>ID:</strong> <?php echo $p['id']; ?></p>
                        <p><strong>Description:</strong> <?php echo $p['description']; ?></p>
                        <p><strong>Category:</strong> <?php echo $p['category_id']; ?></p>
                        <p><strong>Mfg Date:</strong> <?php echo date("M. d, Y", strtotime($p['created_at'])); ?></p>
<!-- 
                        <div class="text-center mt-2">
                            <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="edit-btn">Edit</a>
                            <a href="delete_product.php?id=<?php echo $p['id']; ?>"
                               class="delete-btn"
                               onclick="return confirm('Delete this product?')">
                               Delete
                            </a>
                        </div> -->

                    </div>
                </div>

                <?php } ?>

            </div>
        </div>

    </div>
</div>

</body>
</html>
