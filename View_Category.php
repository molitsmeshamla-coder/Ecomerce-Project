<?php
// include "auth.php";
include "db1.php";

// Fetch all categories
$cats = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Categories</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial; background: #f5f5f5; }
table { width: 80%; margin: 30px auto; background: #fff; border-collapse: collapse; }
th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
h2 { text-align: center; }
a { text-decoration: none; font-weight: bold; color:blueviolet}
.btn{ background-color: blueviolet;color:black;}
.btn:hover{background-color: black;color:white}
</style>
</head>
<body>

<h2>Category List</h2>
<br><br>
<div class="text-center mb-4">
    <a href="add_category.php" class="btn btn-lg">Add Category</a>
</div>
<br><br>
<table>
<tr>
    <th>ID</th>
    <th>Category Name</th>
    <th>Actions</th>
</tr>

<?php while($c = $cats->fetch_assoc()) { ?>
<tr>
    <td><?php echo $c['id']; ?></td>
    <td><?php echo $c['category_name']; ?></td>
    <td>
        <a href="edit_category.php?id=<?php echo $c['id']; ?>" class="btn btn-sm">Edit</a> 
        <a href="delete_category.php?id=<?php echo $c['id']; ?>"
           onclick="return confirm('Delete this category?');" class="btn btn-sm">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
<div class="text-center mb-4">
    <a href="add_subcategory.php" class="btn btn-lg">Manage Subcategory</a>
</div>
<br><br>

</body>
</html>

