<?php
// include "auth.php";
include "db1.php";
// include "header.php";
$msg = "";

if (isset($_POST['add'])) {
    $name = $_POST['cat'];
    $conn->query("INSERT INTO categories (category_name) VALUES ('$name')");
    $msg = "Category Added!";
}
?>
<html>
<head>
<title>Add Category</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Add Category</h2>
<p><?php echo $msg; ?></p>

<form method="POST" class="form-box">
 <!-- <form action="addproduct.php" method="POST" enctype="multipart/form-data"> -->

<label>Category Name</label>
<input name="cat" required>
<!-- 
<button name="add">Add</button> -->
<button type="submit" name="add">Add</button>

</form>

</body>
</html>
