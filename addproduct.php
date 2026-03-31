<?php
//  include "auth.php";
// include "header.php";
include "db1.php";

$msg = "";

// Fetch categories
$cats = $conn->query("SELECT * FROM categories");

if (isset($_POST['add'])) {

$name = $_POST['name'];
$desc = $_POST['description']; // FIXED
$cat  = $_POST['category'];
$sub  = $_POST['subcategory'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$feat  = isset($_POST['featured']) ? 1 : 0;

// Image upload
$img = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$path = "images/" . $img;
$name  = mysqli_real_escape_string($conn, $_POST['name']);
$desc  = mysqli_real_escape_string($conn, $_POST['description']);
$cat   = mysqli_real_escape_string($conn, $_POST['category']);
$sub   = mysqli_real_escape_string($conn, $_POST['subcategory']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$stock = mysqli_real_escape_string($conn, $_POST['stock']);
$feat  = mysqli_real_escape_string($conn, isset($_POST['featured']) ? 1 : 0);


if (!move_uploaded_file($tmp, $path)) {
    die("Image Upload Failed! Check folder permission.");
}

$sql = "INSERT INTO products 
(name, description, category_id, subcategory_id, price, stock, image, featured)
VALUES 
('$name', '$desc', '$cat', '$sub', '$price', '$stock', '$img', '$feat')";


if (!$conn->query($sql)) {
    die("SQL ERROR: " . $conn->error);
}

}
// fetch subcategories dynamically
$subs = $conn->query("SELECT * FROM subcategories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>

<style>
body {
    font-family: Arial;
    background: #f7f7f7;
}
.container {
    width: 450px;
    margin: 50px auto;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 10px #ccc;
}

input, textarea, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 4px;
    border: 1px solid #ccc;
}

button {
    background: blueviolet;
    padding: 12px;
    width: 100%;
    color: #fff;
    border: none;
    font-size: 16px;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background: black;
}
</style>
</head>

<body>

<div class="container">
    <h2>Add Product</h2>

    <form action="addproduct.php" method="POST" enctype="multipart/form-data">
        <!-- <form action="store_product.php" method="POST" enctype="multipart/form-data"> -->


        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Description</label>
        <textarea name="description" rows="3"></textarea>

        <label>Category</label>
       <select name="category" required>
       <option value="">Select Category</option>
        <?php while($c = $cats->fetch_assoc()) { ?>
        <option value="<?php echo $c['id']; ?>">
            <?php echo $c['category_name']; ?>
        </option>
         <?php } ?>
          </select>


        <label>Subcategory</label>
         <select name="subcategory" required>
             <option value="">Select Subcategory</option>
             <?php while($s = $subs->fetch_assoc()) { ?>
             <option value="<?php echo $s['id']; ?>">
            <?php echo $s['subcategory_name']; ?>
            </option>
            <?php } ?>
         </select>


        <label>Price</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock Quantity</label>
        <input type="number" name="stock" required>

        <label>Product Image</label>
        <input type="file" name="image" required>

        <label>Featured Product</label>
        <select name="featured">
            <option value="0">No</option>
            <option value="1">Yes</option>
        </select>

        <!-- <button type="submit">Save Product</button> -->
         <button type="submit" name="add">Save Product</button>


    </form>
</div>

</body>
</html>


