<?php
// include "auth.php";
include "db1.php";

if (!isset($_GET['id'])) {
    die("Product ID not found");
}

$id = $_GET['id'];

// Fetch product
$product = $conn->query("SELECT * FROM products WHERE id='$id'")->fetch_assoc();

// Fetch categories
$cats = $conn->query("SELECT * FROM categories");
// Fetch subcategories
$subs = $conn->query("SELECT * FROM subcategories");

// Update
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $cat  = $_POST['category'];
    $sub  = $_POST['subcategory'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $feat  = $_POST['featured'];

    $img = $product['image']; // old image

    // New image uploaded?
    if (!empty($_FILES['image']['name'])) {
        $newImg = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "images/" . $newImg);
        $img = $newImg;
    }

    // Update DB
    $sql = "
    UPDATE products SET
        name='$name',
        description='$desc',
        category_id='$cat',
        subcategory_id='$sub',
        price='$price',
        stock='$stock',
        featured='$feat',
        image='$img'
    WHERE id='$id'
    ";

    if ($conn->query($sql)) {
        echo "<script>alert('Product Updated');window.location='view.php';</script>";
    } else {
        echo $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<style>
body { font-family: Arial; background: #f3f3f3; }
.container { width: 450px; margin: 40px auto; background: #fff; padding: 20px;
             border-radius: 8px; box-shadow: 0 0 10px #ccc; }
input, textarea, select { width: 100%; padding: 8px; margin: 7px 0; }
button { width:100%; padding: 10px; background: blueviolet; color:#fff; border:none; border-radius:5px; }
</style>
</head>
<body>

<div class="container">

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>
<input type="text" name="name" value="<?php echo $product['name']; ?>" required>

<label>Description</label>
<textarea name="description"><?php echo $product['description']; ?></textarea>

<label>Category</label>
<select name="category" required>
<?php while($c = $cats->fetch_assoc()) { ?>
    <option value="<?php echo $c['id']; ?>" 
        <?php if($product['category_id']==$c['id']) echo "selected"; ?>>
        <?php echo $c['category_name']; ?>
    </option>
<?php } ?>
</select>

<label>Subcategory</label>
<select name="subcategory" required>
<?php while($s = $subs->fetch_assoc()) { ?>
    <option value="<?php echo $s['id']; ?>" 
        <?php if($product['subcategory_id']==$s['id']) echo "selected"; ?>>
        <?php echo $s['subcategory_name']; ?>
    </option>
<?php } ?>
</select>

<label>Price</label>
<input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>">

<label>Stock</label>
<input type="number" name="stock" value="<?php echo $product['stock']; ?>">

<label>Current Image</label><br>
<img src="images/<?php echo $product['image']; ?>" width="120"><br><br>

<label>Change Image (optional)</label>
<input type="file" name="image">

<label>Featured</label>
<select name="featured">
    <option value="0" <?php if($product['featured']==0) echo "selected"; ?>>No</option>
    <option value="1" <?php if($product['featured']==1) echo "selected"; ?>>Yes</option>
</select>

<button type="submit" name="update">Update Product</button>

</form>

</div>

</body>
</html>
