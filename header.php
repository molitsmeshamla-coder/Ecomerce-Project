<?php
// session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db1.php";
// include "functions.php";


$user_id = $_SESSION['user_id'] ?? 0;

$cart_count = 0;

if ($user_id > 0) {
    $count_sql = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = $user_id";
    $count_result = $conn->query($count_sql);
    if ($count_result && $count_result->num_rows > 0) {
        $cart_count = $count_result->fetch_assoc()['total_items'] ?? 0;
    }
}

$cart_total = 0;

if ($user_id > 0) {
    $total_sql = "SELECT SUM(c.quantity * p.price) AS total 
                  FROM cart c 
                  JOIN products p ON c.product_id = p.id 
                  WHERE c.user_id = $user_id";

    $total_result = $conn->query($total_sql);
    
    if ($total_result && $total_result->num_rows > 0) {
        $cart_total = $total_result->fetch_assoc()['total'] ?? 0;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Macand Candles Store</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" type="text/css" rel="stylesheet">
    <style>
    .img-responsive{
        padding-left: 100px;
    }
    .d-flex{
        padding-left: 100px;
    }
    .currency-select {
        color:black;
        text-decoration: none;
    }
    
    .dropdown-menu  :hover{
        background-color: blueviolet;
        color: black;
    }
    .dropdown-item currency-select {
        background-color: white;
        color:black;
    }
   .dropdown-item currency-select:hover{
    background-color: blueviolet;
    color:white;
   }
   i{
    color: black;
   }
   .top-bar {
            background: #1e1e1e;
            padding: 8px 20px;
            color: white;
        }
     a{text-decoration: none;
    color:white}   
   .nav-link  a{
    color: white;
   }
    </style>
</head>

<body>
   
  <div class="container-fluid" style="background-image:url(images/main-banner-1-1903x903.jpg);">


<!-- ========== MAIN MENU NAVBAR ========== -->
<nav class="navbar navbar-expand-lg  shadow-sm py-2">
    <div class="container">

        <!-- Categories Menu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="mainNav">
            <?php include "navbar.php"; ?>
            <!--<ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/category&amp;path=20">Candles</a></li>
               <li class="nav-item dropdown"><a class="nav-link" href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/category&path=18">Candlestick</a></li>
               <li class="nav-item"><a class="nav-link" href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/category&amp;path=57">Beeswax</a></li>
                <li class="nav-item"><a class="nav-link" href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/category&amp;path=25">Jewel Candles</a></li>
                <li class="nav-item"><a class="nav-link" href="">Lanterns</a></li>
                <li class="nav-item"><a class="nav-link" href="#">More</a>
          <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="moreMenu" data-bs-toggle="dropdown" aria-expanded="false">
        More
    </a>

    <ul class="dropdown-menu" aria-labelledby="moreMenu">
        <li><a class="dropdown-item" href="#">Scented Candle</a></li>
        <li><a class="dropdown-item" href="#">Featured</a></li>
        <li><a class="dropdown-item" href="#">Blogs</a></li>
    </ul>
</li>
            </ul>-->
             <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown"><img src="images/en-gb.png">&nbsp;&nbsp;Language</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><img src="images/en-gb.png" >&nbsp;&nbsp;English</a></li>
                        <li><a class="dropdown-item" href="#" ><img src="images/ar.png" >&nbsp;&nbsp;Arabic</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">$ Currency</a>
                    <ul class="dropdown-menu currency-menu">
                        <li> <button class="dropdown-item currency-select btn btn-link btn-block" type="button" name="EUR">€ Euro</button></li>
                        <li> <button class="dropdown-item currency-select btn btn-link btn-block" type="button" name="GBP">£ Pound Sterling</button></li>
                         <li><button class="dropdown-item currency-select btn btn-link btn-block" type="button" name="USD">$ US Dollar</button> </li>
                    </ul>
             </div>
    
        </div>

    </div>
</nav>

        <!--Inner nav bar-->
        <nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item dropdown mx-2">
  <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-person-fill"></i> My Account
  </a>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="Login1.php">Admin</a></li>
    <li><a class="dropdown-item" href="Register.php">Register</a></li>
    <li><a class="dropdown-item" href="login.php">Login</a></li>
    <li><a class="dropdown-item" href="wishlist.php">Wish List</a></li>
    <li><a class="dropdown-item" href="Cart_view.php">Shopping Cart</a></li>
    <li><a class="dropdown-item" href="checkout.php">Checkout</a></li>
  </ul>
</li>

       

        <li class="nav-item">
        <img src="images/logo.jpg" title="Macand Candles Store" alt="Macand Candles Store" class="img-responsive">&nbsp;&nbsp;&nbsp;
        </li>
      
      <form class="d-flex" role="search">
        <!-- <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/> -->
         <li class="nav-item mx-2"><a class="nav-link" href="productlist.php"><i class="bi bi-search"></i></a></li>
        <!--<button class="btn btn-outline-success" type="submit">Search</button>-->
        <li><a href="cart_view.php"> <i class="fa fa-shopping-cart"></i> <?= $cart_count ?> item(s) - $ <?= number_format($cart_total, 2) ?>
</a>
</i></li>
      </form>
      </ul>
    </div>
  </div>
</nav>
    </div>      
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
</body>
</html>