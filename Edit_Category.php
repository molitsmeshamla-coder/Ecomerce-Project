<?php
include "auth.php";
include "db1.php";

if (!isset($_GET['id'])) {
    die("Category ID missing.");
}

$id = $_GET['id'];

// Fetch category
$cat = $conn->query("SELECT * FROM categories WHERE id='$id'")->fetch_assoc();

// Update category
if (isset($_POST['update'])) {
    $name = $_POST['category_name'];

    $sql = "UPDATE categories SET category_name='$name' WHERE id='$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Category Updated Successfully');window.location='view_category.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Category</title>
<style>
body { font-family: Arial; background: #f3f3f3; }
.container { width: 350px; padding: 20px; margin: 50px auto; background: #fff;
            border-radius: 8px; box-shadow: 0 0 10px #ccc; }
input { width: 100%; padding: 10px; margin: 8px 0; }
button { width: 100%; padding: 10px; background: blueviolet; color: #fff; border: none; }
</style>
</head>
<body>

<div class="container">
<h2>Edit Category</h2>

<form method="POST">

<label>Category Name</label>
<input type="text" name="category_name" value="<?php echo $cat['category_name']; ?>" required>

<button type="submit" name="update">Update Category</button>

</form>
</div>

</body>
</html>

