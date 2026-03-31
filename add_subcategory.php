<?php
//  include "auth.php";
include "db1.php";

$msg = "";

$cats = $conn->query("SELECT * FROM categories");

if (isset($_POST['add'])) {
    $cat = $_POST['category'];
    $name = $_POST['sub'];

    $conn->query("INSERT INTO subcategories (category_id, subcategory_name)
                  VALUES ('$cat', '$name')");

    $msg = "Subcategory Added!";
}
?>
<html>
<head>
<title>Add Subcategory</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Add Subcategory</h2>
<p><?php echo $msg; ?></p>

<form method="POST" class="form-box">
  <!-- <form action="addproduct.php" method="POST" enctype="multipart/form-data">    -->

<label>Category</label>
<select name="category">
<?php while($c = $cats->fetch_assoc()) { ?>
<option value="<?php echo $c['id']; ?>"><?php echo $c['category_name']; ?></option>
<?php } ?>
</select><br><br>

<label>Subcategory Name</label>
<input name="sub" required><br><br>

<button name="add">Add</button>

</form>

</body>
</html>
