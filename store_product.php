<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Product</title>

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
    width:200px;
}

button:hover {
    background: black;
}
</style>
</head>

<body>

<div class="container">
    <h2>Add Product</h2>

    <form action="store_product.php" method="POST" enctype="multipart/form-data">

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Description</label>
        <textarea name="description" rows="3"></textarea>

        <label>Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Flowers">Flowers</option>
            <option value="Vegetables">Vegetables</option>
            <option value="Fruits">Fruits</option>
        </select>

        <label>Subcategory</label>
        <input type="text" name="subcategory" placeholder="Type subcategory">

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

        <button type="submit">Edit Product</button>
         <button type="submit">Delete Product</button>
    </form>
</div>

</body>
</html>

