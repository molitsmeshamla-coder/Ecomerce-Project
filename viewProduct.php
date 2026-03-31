<?php
// include "auth.php";
include "db1.php";

$products = $conn->query("
SELECT products.*, categories.category_name, subcategories.subcategory_name 
FROM products
LEFT JOIN categories ON products.category_id = categories.id
LEFT JOIN subcategories ON products.subcategory_id = subcategories.id
");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Products</title>
<link rel="stylesheet" href="style.css">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
  table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 10px;
}
.btn{
    background-color: blueviolet;
}
</style>
</head>
<body>

<h2>Products List</h2>

<div class="text-center mb-4">
    <a href="addproduct.php" class="btn btn-primary btn-lg">Add Product</a>
</div>
<br><br>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
    </thead>

    

<!-- <table border="1" width="100%" cellpadding="10">
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Subcategory</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>
</tr> -->
 <tbody>
        
<?php while($p = $products->fetch_assoc()) { ?>
<tr>
<td><?php echo $p['id']; ?></td>

<td><img src="images/<?php echo $p['image']; ?>" width="60"></td>

<td><?php echo $p['name']; ?></td>

<td><?php echo $p['category_name']; ?></td>

<td><?php echo $p['subcategory_name']; ?></td>

<td><?php echo $p['price']; ?></td>

<td><?php echo $p['stock']; ?></td>

<td>
    <a class="btn" href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a> 
    <a class="btn" href="delete_product.php?id=<?php echo $p['id']; ?>"
       onclick="return confirm('Delete this product?');">
       Delete
    </a>
</td>
</tr>

<?php } ?>
 </tbody>
</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>


