<?php
// session_start();

// -------------------- DATABASE CONNECTION --------------------
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecomerce";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("DB Connection Failed: " . $conn->connect_error); }
//----------------------------header-----------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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

// -------------------- USER CART --------------------
$user_id = $_SESSION['user_id'] ?? 0;
$cart_count = 0;
$cart_total = 0;
if ($user_id > 0) {
    $q = $conn->query("SELECT SUM(quantity) AS total FROM cart WHERE user_id=$user_id");
    $cart_count = $q->fetch_assoc()['total'] ?? 0;

    $total_sql = "SELECT SUM(c.quantity * p.price) AS total 
                  FROM cart c JOIN products p ON c.product_id = p.id 
                  WHERE c.user_id = $user_id";
    $total_result = $conn->query($total_sql);
    $cart_total = $total_result->fetch_assoc()['total'] ?? 0;
}

// -------------------- CAROUSEL IMAGES --------------------
$carouselImages = [];
$res = $conn->query("SELECT image FROM carouselimages ORDER BY id ASC");
while ($row = $res->fetch_assoc()) { $carouselImages[] = $row['image']; }
$carouselChunks = array_chunk($carouselImages, 4);

// -------------------- MOST POPULAR PRODUCTS --------------------
$popularProducts = [];
$res = $conn->query("SELECT * FROM products ORDER BY id ASC");
while ($row = $res->fetch_assoc()) { $popularProducts[] = $row; }
$popularChunks = array_chunk($popularProducts, 4);

// -------------------- FEATURED PRODUCTS --------------------
$featuredProducts = [];
$res = $conn->query("SELECT * FROM products");
while ($row = $res->fetch_assoc()) { $featuredProducts[] = $row; }
$featuredChunks = array_chunk($featuredProducts, 4);

// -------------------- BLOGS --------------------
$blogs = $conn->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 2");

// -------------------- TESTIMONIAL --------------------
$testimonial = $conn->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 1")->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Macand Candles Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; }
h2.section-title { font-size:36px; font-weight:bold; margin-bottom:30px; }
a i{color: white; padding-left: 50px;}
a{ text-decoration:none; color:white; }
.heading-container { text-align: center; margin: 40px 0;  background: url(images/divider.png) no-repeat center center; }
.tabs { list-style: none; display: flex; justify-content: center; gap: 30px; margin-bottom: 40px; padding: 0; }
.tabs li a { text-decoration: none; color: #000; font-weight: bold; }
.tabs li a:hover{color:blueviolet;}
.section-title { font-size: 40px; font-family: 'Playfair Display', serif; }

/* Product Cards */
.product-card { position:relative; text-align:center; background:#fff; border:1px solid #eee; overflow:hidden; transition:.3s; }
.card-header,.card-footer { padding:15px; transition:.4s ease; background:#fff; }
.product-card:hover .card-header,.product-card:hover .card-footer { background:#800080; color:#fff; }
.img-wrapper img { width:100%; height:250px; object-fit:cover; }
.overlay { position:absolute; top:0; left:0; width:100%; height:100%; display:flex; justify-content:center; align-items:center; opacity:0; transition:.3s; }
.product-card:hover .overlay { opacity:1; background:transparent; }
.icon-row { display:flex; gap: 6px; }
.icon-box { background:#000; color:white; width: 50px; height: 50px;display:flex; justify-content:center; align-items:center; cursor:pointer;   padding: 0; }
.icon-box i{color: white;font-size: 20px;justify-content: center;align-items: center;align-self: center;align-content: center;  line-height: 1;}
.icon-box:hover i { color:blueviolet; }
.product-card h3 { font-size:16px; margin:0; color:inherit; }
.stars { color:#FFD700; margin-bottom:5px; }
.price { font-weight:bold; color:inherit; }

/* Blog/Testimonial */
.blog-item { display:flex; margin-bottom:40px; align-items:center; }
.blog-img { width:230px; height:200px; border-radius:8px; overflow:hidden; position:relative; }
.blog-img img { width:100%; height:100%; object-fit:cover; }
.hover-icons { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%) scale(0.7); display:flex; gap:15px; opacity:0; transition:.4s ease; }
.blog-img:hover .hover-icons { opacity:1; transform:translate(-50%,-50%) scale(1); }
.hover-icons i { width:40px; height:40px; background:white; color:#8a2be2; border-radius:50%; display:flex; justify-content:center; align-items:center; }
.blog-content { margin-left:25px; }
.blog-content h4 { font-size:24px; font-weight:bold; }
.blog-content p { margin-top:8px; }
.read-more { color:purple; font-weight:600; text-decoration:none; }

/* Testimonial */
#testimonialCarousel .carousel-item { transition: transform 0.6s ease-in-out, opacity 0.6s ease-in-out;}
#testimonialCarousel .carousel-item .text-center {background: #fff;border: 1px solid #e1e1e1;border-radius: 14px;padding: 40px;margin: 10px;box-shadow: 0 0 12px rgba(0,0,0,0.08);}
/* Profile Image */
#testimonialCarousel img.rounded-circle {width: 120px;height: 120px;border-radius: 50%;border: 4px solid #8a2be2 !important;object-fit: cover;}
/* Message Text */
#testimonialCarousel p.fst-italic {font-size: 18px;margin-top: 15px;color: #444;}
/* Customer Name */
#testimonialCarousel h5 { font-size: 20px;font-weight: bold;margin-top: 15px;display: inline-block;padding-bottom: 5px;border-bottom: 3px solid #8a2be2;}
/* --- CAROUSEL INDICATORS (DOTS) --- */
#testimonialCarousel .carousel-indicators { bottom: -35px;}
#testimonialCarousel .carousel-indicators [data-bs-target] {width: 12px;height: 12px; border-radius: 50%;background-color: #c7c7c7;border: none;margin: 0 4px;}
#testimonialCarousel .carousel-indicators .active { background-color: #8a2be2;}
/* --- NAVIGATION CONTROLS --- */
#testimonialCarousel .carousel-control-prev-icon,
#testimonialCarousel .carousel-control-next-icon {    filter: invert(25%) sepia(80%) saturate(600%) hue-rotate(245deg);}
#testimonialCarousel .carousel-control-prev,
#testimonialCarousel .carousel-control-next { width: 7%;}
    .footer{
        background-image: url(images/parallax-bg.jpg);
        width: 100%;
        height: 50%;
    }
    .footer::before {
    content: "";
    position:absolute;
    width: 100%;
    height: 52%;

    /* Dark Glass Effect */
    background: rgba(0, 0, 0, 0.7);

    
    z-index: 0;
}
   a{
        text-decoration: none;
        color: black;
    }
    .row{
        display: flex;
    }
    .btn btn-default btn-lg{
        background-color: blueviolet;
    }
    .newsletter{
        padding-left: 50px;
        padding-top: 20px;
    }
    #images{
        padding-top: 20px;
        padding-left: 300px;
    }
    .powered{
        padding-left: 100px;
    }
    .bottom-footer{
        background-color: black;
        height:50px;
        color:white;
    }
    a{
        text-decoration: none;
        color:white;
    }
    .footer{
        color: white;
    }
    .btn{
        background-color: blueviolet;
        color: white;
    }
    .btn:hover{
        color:black
    }
    /* h6{
        padding-top: 20px;
        padding-left: 100px;
        color: white;
    } */
      .footer-services {
        display: flex;
        justify-content: space-around;
        align-items: center;
        /* background-color: #333; Matches the dark background in reference */
        /* padding: 40px 20px; */
        color: white;
    }
    .service-item {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .service-item img {
        width: 60px;
        height: 60px;
        background-color: #fff;
        border-radius: 50%;
        padding: 10px;
        object-fit: contain;
    }
    .service-text h6 {
        margin: 0;
        font-weight: bold;
        font-size: 14px;
        color: #fff;
    }
    .service-text p {
        margin: 0;
        font-size: 12px;
        color: #ccc;
    }
    li a{text-decoration: none;
    color: white;
     list-style: none;}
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

    
<div class="container-fluid p-0">

<!-- ------------------ MAIN CAROUSEL ------------------ -->
<?php include "carousel.php"; 
 include "carousel2.php"; ?>

<!-- ------------------ MOST POPULAR PRODUCTS ------------------ -->
 <div class="heading-container">
<h2 class="section-title mt-5 text-center">Most Popular Products</h2></div>
 <ul class="tabs">
        <li><a href="#">NEW PRODUCTS</a><img src ="images/candle.png"style="padding-left:50px;"></li>
        <li><a href="#">BESTSELLER</a><img src ="images/candle.png"style="padding-left:50px;"></li>
        <li><a href="#">SPECIAL PRODUCTS</a></li>
    </ul>

<div id="popularCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php $active='active'; foreach($popularChunks as $chunk): ?>
      <div class="carousel-item <?= $active ?>">
        <div class="row">
          <?php foreach($chunk as $p): ?>
            <div class="col-md-3 mb-3">
              <div class="product-card">
                <div class="card-header"><h3><?= htmlspecialchars($p['name']) ?></h3></div>
                <div class="img-wrapper">
                  <img src="images/<?= htmlspecialchars($p['image']) ?>">
                  <div class="overlay">
                    <div class="icon-row">
                      <div class="icon-box"><a href="wishlist.php?product_id=<?= $p['id'] ?>"><i class="fa fa-heart"></i></a></div>
                      <div class="icon-box"><a href="#" data-bs-toggle="modal" data-bs-target="#productModal" onclick="document.getElementById('productFrame').src='productView.php?id=<?= $p['id'] ?>'"><i class="fa fa-eye"></i></a></div>
                      <div class="icon-box"><i class="fa fa-retweet"></i></div>
                      <div class="icon-box"><a href="AddtoCart.php?id=<?= $p['id'] ?>"><i class="fa fa-shopping-cart"></i></a></div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <div class="stars">★★★★★</div>
                  <div class="price">$<?= number_format($p['price'],2) ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php $active=''; endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#popularCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
  <button class="carousel-control-next" type="button" data-bs-target="#popularCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>
<!-- ------------------ FIXED BACKGROUNG IMAGE ------------------ -->
<?php include "fixedbackgroundimage.php";?>

<!-- ------------------ FEATURED PRODUCTS ------------------ -->

<div class="heading-container">
    <h2 class="section-title mt-5 text-center">Featured Products</h2>
</div>
<div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        <?php $active='active'; foreach($featuredChunks as $chunk): ?>
        <div class="carousel-item <?= $active ?>">
            <div class="row">

                <?php foreach($chunk as $f): ?>
                <div class="col-md-3 mb-3">
                    <div class="product-card">

                        <!-- Title -->
                        <div class="card-header">
                            <h3><?= htmlspecialchars($f['name']) ?></h3>
                        </div>

                        <!-- Image + Overlay -->
                        <div class="img-wrapper">
                            <img src="images/<?= htmlspecialchars($f['image']) ?>">

                            <div class="overlay">
                                <div class="icon-row">

                                    <div class="icon-box">
                                        <a href="wishlist.php?product_id=<?= $f['id'] ?>">
                                            <i class="fa fa-heart"></i>
                                        </a>
                                    </div>

                                    <div class="icon-box">
                                        <a href="#" 
                                           data-bs-toggle="modal" 
                                           data-bs-target="#productModal"
                                           onclick="document.getElementById('productFrame').src='productView.php?id=<?= $f['id'] ?>'">
                                           <i class="fa fa-eye"></i>
                                        </a>
                                    </div>

                                    <div class="icon-box">
                                        <i class="fa fa-retweet"></i>
                                    </div>

                                    <div class="icon-box">
                                        <a href="AddtoCart.php?id=<?= $f['id'] ?>">
                                            <i class="fa fa-shopping-cart"></i>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="card-footer">
                            <div class="stars">
                                <?= str_repeat("★", $f['rating']) . str_repeat("☆", 5 - $f['rating']) ?>
                            </div>
                            <div class="price">$<?= number_format($f['price'],2) ?></div>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>

        <?php $active=''; endforeach; ?>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>


<!-- ------------------ Last carousel ------------------ -->
<!-- <h2 class="section-title text-center mt-4">Gallery</h2> -->
<div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php foreach($carouselChunks as $i=>$chunk): ?>
      <div class="carousel-item <?= $i==0?'active':'' ?>">
        <div class="d-flex justify-content-center gap-3 py-3">
          <?php foreach($chunk as $img): ?>
            <img src="images/<?= $img ?>"width="185px" height="175px"gap="20px">
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>


<!-- ------------------ BLOGS & TESTIMONIAL ------------------ -->
<div class="row mt-5 container mx-auto">
  <div class="col-md-6">
    <h2 class="section-title">Latest Blogs</h2>
    <?php while($b=$blogs->fetch_assoc()): ?>
      <div class="blog-item">
        <div class="blog-img">
          <img src="images/blog-1-1043x650.jpg">
           <!-- <img src="images/<?= htmlspecialchars($b['image']) ?>"> -->
          <!-- <img src="images/<?= $b['image'] ?>"> <img src="images/<?= $blog['image'] ?>" class="blog-img" alt=""> -->
          <div class="hover-icons"><i class="bi bi-search"></i><i class="bi bi-link-45deg"></i></div>
        </div>
        <div class="blog-content">
          <small><?= date("Y-m-d",strtotime($b['created_at'])) ?></small>
          <h4><?= $b['title'] ?></h4>
          <p><?= substr($b['description'],0,120) ?>...</p>
          <a href="#" class="read-more">Read More</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
<?php
$testimonials = [];
$ti = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");

while ($row = $ti->fetch_assoc()) {
    $testimonials[] = $row;
}
?>
<div class="col-md-6">
    <h2 class="section-title">Testimonial</h2>

<div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicators -->
    <div class="carousel-indicators">
        <?php foreach ($testimonials as $index => $t): ?>
            <button type="button"
                    data-bs-target="#testimonialCarousel"
                    data-bs-slide-to="<?= $index ?>"
                    class="<?= $index == 0 ? 'active' : '' ?>">
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
        <?php foreach ($testimonials as $index => $t): ?>
        <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
            <div class="text-center p-5">

                <!-- Profile Image -->
                <img src="images/<?= htmlspecialchars($t['image']) ?>"
                     class="rounded-circle mb-3"
                     style="width:120px;height:120px;object-fit:cover;border:4px solid #7b2cbf;">

                <!-- Message -->
                <p class="fs-5 fst-italic">
                    "<?= htmlspecialchars($t['message']) ?>"
                </p>

                <!-- Name -->
                <h5 class="fw-bold mt-3">
                    <?= htmlspecialchars($t['customer_name']) ?>
                </h5>

            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>
</div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>
</div>
</div>

<!-- ------------------ Footer ------------------ -->

    <div class="container-fluid">
      <div class="footer container-fluid">
        <div class="footer-services">
    <div class="service-item">
        <img src="images/truck.jpg" alt="Delivery">
        <div class="service-text">
            <h6>Free World Delivery</h6>
            <p>Orders Over $100</p>
        </div>
    </div>

    <div class="service-item">
        <img src="images/dollar.jpg" alt="Guarantee">
        <div class="service-text">
            <h6>Money Back Guarantee</h6>
            <p>Within 30 Days</p>
        </div>
    </div>

    <div class="service-item">
        <img src="images/headset.jpg" alt="Support">
        <div class="service-text">
            <h6>Best Online Support</h6>
            <p>Hours: 8am - 11pm</p>
        </div>
    </div>

    <div class="service-item">
        <img src="images/pigybank.jpg" alt="Win">
        <div class="service-text">
            <h6>Win $100 To Shop</h6>
            <p>Enter Now</p>
        </div>
    </div>
</div><br>
           
            <table>
                <tr>
                    <td>
                <div class="contact">
                   <h5 class="">Store Information</h5>
                   <ul >
                   <li><i class="fa fa-map-marker"></i><span>Macand Candles Store<br> United States</span>
                   </li>
                   <li><i class="fa fa-phone"></i><span>000-000-0000</span>
                   </li>
                   <li><i class="fa fa-fax"></i> <span>123456</span>
                   </li>
                   <li><i class="fa fa-envelope-o"></i><span><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="057664696076457c6a7077666a6875646b7c2b666a68">[email&#160;protected]</a></span>
                   </li>
                   </ul>
                   </div>
                    </td>
                 <td>
                <div class="info">
			<h5>Information</h5>
			<ul class="list-unstyled">
								<li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=information/information&amp;information_id=4">About Us</a></li>
								<li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=information/information&amp;information_id=6">Delivery Information</a></li>
								<li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=information/information&amp;information_id=3">Privacy Policy</a></li>
								<li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=information/information&amp;information_id=5">Terms &amp; Conditions</a></li>
								<li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=information/sitemap">Site Map</a></li>
			</ul>
		  </div>
                 </td>
                 <td>
		  		  <div class="extra-link">
			<h5>Extras</h5>
			<ul class="list-unstyled">
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/manufacturer">Brands</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=account/voucher">Gift Certificates</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=affiliate/login">Affiliate</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/special">Specials</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=information/contact">Contact Us</a></li>	  
			</ul>
		  </div>
                 </td>
		  <td>
		  <div class="Account">
			<h5>My Account</h5>
			<ul class="list-unstyled">
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=account/account">My Account</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=account/order">Order History</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=account/wishlist">Wish List</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=account/newsletter">Newsletter</a></li>
			  <li><a href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=account/return/add">Returns</a></li>
			</ul>
		  </div>
            
</td>
<td>
  <div class="block-social">
  <ul>
    <li class="facebook"><a href="#"><span>Facebook</span></a></li>
    <li class="twitter"><a href="#"><span>Twitter</span></a></li>
    <li class="youtube"><a href="#"><span>YouTube</span></a></li>
    <li class="googleplus"><a href="#"><span>Google +</span></a></li>
    <li class="pinterest"><a href="#"><span>Pinterest</span></a></li>
  </ul>
</div>
</td>
<td >
     <div class="newsletter">
	<h5 class="news-title">Sign Up For Our Newsletter</h5>
	
	<div class="newsright">
		<form action="" method="post">
			<div class="form-group required">
				<label class="col-sm-2 control-label" for="input-firstname">Email</label>
				<div class="input-news">
				  <input type="email" name="txtemail" id="txtemail" value="" placeholder="Enter Your Email Address" /><button type="submit" class="btn btn-default btn-lg" >Subscribe</button> 
				</div>			
			</div>
		</form>
	<div class="sub_detail">You may unsubscribe at any moment. <br>For that purpose, please find our <br>contact info in the legal notice.<br><br><br></div>
</div>
            </div>
</td>
</tr></table>
		  </div>

        </div>
<div class="bottom-footer">
    <div class="row">
<div class="col-6">
    <p id="powered" class="powered">Powered By <a href="http://www.opencart.com" style="text-decoration: underline;color:white">OpenCart</a> Macand Candles Store &copy; 2025</p>
</div>
     <div class="col-6" id="images">
<img src="images/visa.png" alt="visa" width="32" height="20">
<img src="images/discover.png" alt="discover" width="32" height="20">
<img src="images/american_express.png" alt="american_express" width="32" height="20">
<img src="images/google_wallet.png" alt="google_wallet" width="32" height="20">
<img src="images/paypal.png" alt="paypal" width="32" height="20">
</div>
    </div>
</div>

<!-- ------------------ PRODUCT MODAL ------------------ -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Product Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body p-0"><iframe id="productFrame" src="" width="100%" height="500" frameborder="0"></iframe></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>