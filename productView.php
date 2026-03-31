<?php
include "db1.php";

$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $row['name']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.modal-product-img {
    width: 100%;
    border-radius: 5px;
}

.price-box h3 {
    font-size: 28px;
    font-weight: bold;
}

.qty-input {
    width: 70px;
    text-align: center;
}
.btn{
    color: black;
    background-color: blueviolet;
}
.btn:hover{
    color: white;
    background-color: black;
}
</style>

</head>
<body class="p-4">

<div class="container-fluid">
    <div class="row">

        <!-- LEFT: PRODUCT IMAGE -->
        <div class="col-md-6">
            <img src="images/<?= $row['image']; ?>" class="modal-product-img">
        </div>

        <!-- RIGHT: DETAILS -->
        <div class="col-md-6">

            <h2><?= $row['name']; ?></h2>

            <p><strong>Brand:</strong> Canon</p>
            <p><strong>Product Code:</strong> Product <?= $row['id']; ?></p>
            <p><strong>Reward Points:</strong> 600</p>
            <p><strong>Availability:</strong> product<?= $row['stock'] ;?></p>

            <div class="price-box my-3">
                <h3>$<?= number_format($row['price'], 2); ?></h3>
                <small>Ex Tax: $89.00</small>
            </div>

            <p><?= $row['description']; ?></p>

            <div class="d-flex align-items-center mt-4">

                <input type="number" value="1" min="1" class="form-control qty-input me-3">

               
                     <a href="AddtoCart.php" class="btn">ADD TO CART</a>
                
                   <a href="wishlist_add.php" class="btn btn-sm"> <i class="fa fa-heart"></i></a>
               

            
                  <a href="#" class="btn btn-sm"><i class="fa fa-exchange"></i></a>
        

            </div>

        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
