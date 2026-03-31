<?php
session_start();
include "db1.php";

// Get page from URL
$page = $_GET['page'] ?? "home";

// Pages that must run ALONE without header/footer (important for redirect pages)
$standalone = ["AddtoCart", "PlaceOrder", "Logout"];

if (in_array($page, $standalone)) {
    include $page . ".php";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Macand Candles Store</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  
<div class="container-fluid p-0" style="background-image:url(images/main-banner-1-1903x903.jpg);">

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db1.php";
include "functions.php";

$user_id = $_SESSION['user_id'] ?? 0;

$cart_count = 0;

if ($user_id > 0) {
    $q = $conn->query("SELECT SUM(quantity) AS total FROM cart WHERE user_id=$user_id");
    $cart_count = $q->fetch_assoc()['total'] ?? 0;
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

<!-- 🔼 DO NOT ADD <html> <head> <body> TAGS HERE -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">

<style>
    .img-responsive{ padding-left:100px; }
    .d-flex{ padding-left:100px; }
    .currency-select{ color:black; }
    .dropdown-menu :hover{ background-color: blueviolet; color:white; }
    .top-bar{ background:#1e1e1e; padding:8px 20px; color:white; }
    a{ text-decoration:none; color:white; }
    i{ color:black; }
    a i{color: white; padding-left: 50px;}
</style>

<div class="container-fluid" style="background-image:url(images/main-banner-1-1903x903.jpg);">

<!-- 🔵 Top Bar -->
<div class="top-bar d-flex justify-content-between align-items-center">
    <div>
        <i class="bi bi-laptop"></i>
        <i class="bi bi-tablet ms-3"></i>
        <i class="bi bi-phone ms-3"></i>
    </div>

    <div>
        <button class="btn btn-success btn-sm" style="color:black;">Add to Cart</button>
        <button class="btn btn-light btn-sm">Get Unlimited Downloads</button>
    </div>
</div>

<!-- 🔵 Main Menu Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm py-2">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <?php include "navbar.php"; ?>
        </div>
    </div>
</nav>

<!-- 🔵 Inner Nav -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <ul class="navbar-nav me-auto">

            <li class="nav-item dropdown mx-2">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-fill"> My Account</i>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="Login1.php">Admin</a></li>
                    <li><a class="dropdown-item" href="Register.php">Register</a></li>
                    <li><a class="dropdown-item" href="login.php">Login</a></li>
                    <li><a class="dropdown-item" href="wishlist.php">Wish List</a></li>
                    <li><a class="dropdown-item" href="cart_view.php">Shopping Cart</a></li>
                    <li><a class="dropdown-item" href="checkout.php">Checkout</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <img src="images/logo.jpg" class="img-responsive" alt="Macand Candles Store">
            </li>

        </ul>

        <form class="d-flex">
            <!-- <input class="form-control me-2" type="search" placeholder="Search"> -->
            <a href="productlist.php" class="nav-link"><i class="bi bi-search"></i></a>

            <a href="#" class="nav-link">
              <i class="fa fa-shopping-cart"></i> <?= $cart_count ?> item(s) - $ <?= number_format($cart_total, 2) ?>
            </a>
        </form>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</div>


</div>

<div class="container-fluid p-0">



    <?php
    // ROUTE NORMAL PAGES
    switch ($page) {

      case "home":
        include "carousel.php";
        echo "<br><br>";
        include "carousel2.php";
        echo "<br><br>";
        include "mostpopular.php";
        echo "<br><br>";
        include "fixedbackgroundimage.php";
        echo "<br><br>";
        include "featured.php";
        echo "<br><br>";
        include "lastcarousel.php";
        echo "<br><br>";
        include "blogandtestimonial.php";
        break;

      case "products":
        include "products.php";
        break;

      case "cart":
        include "cart_view.php";
        break;

      case "checkout":
        include "checkout.php";
        break;

      default:
        include "404.php";
        break;
    }
    ?>

  </div>

  <?php include "footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


