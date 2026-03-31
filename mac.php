<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Macand Candles Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="style.css" type="text/css" rel="stylesheet">
      <style>
    .img-responsive{
        padding-left: 100px;
    }
    .d-flex{
        padding-left: 100px;
    }
    .image{
      width: 280px;
      height: 200px;
      padding-left:40px;
      padding-right:40px;
    }
    .row{
      padding-left: 50px;
    }
    a{
      text-decoration: none;
    }
    .testimonial-image{
      border: 4px solid #7601ab;
      justify-content: center;
      width:100px;
      height: 100px;
      border-radius: 50%;
    }
    .Testimonial{
      background-image: url(images/testimonial1-bkg.png);
      background-repeat: no-repeat;
      height:500px ;
    }
    </style>
</head>
<body>
    <div class="container-fluid" style="background-image:url(images/main-banner-1-1903x903.jpg);">

      <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
            <span class="navbar-toggler-icon"></span>
        </button>
            <ul class="navbar-nav align-items-center"style="padding:right ;">
                <li class="nav-item mx-2">
                    <a class="btn btn-success btn-sm" href="#"> <i class="bi bi-cart">Add to Cart</i></a>
                </li>

                <li class="nav-item mx-2">
                    <a class="btn btn-outline-light btn-sm" href="#">Downloads</a>
                </li>
                
                <li class="nav-item mx-2">
                    <a class="nav-link" href="#"><i class="bi bi-cart"></i></a>
                </li>

            </ul>

</nav>

<!-- ========== MAIN MENU NAVBAR ========== -->
<nav class="navbar navbar-expand-lg  shadow-sm py-2">
    <div class="container">

        <!-- Categories Menu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="https://codezeel.com/opencart/OPC02/OPC020049/index.php?route=product/category&amp;path=20">Candles</a></li>
               <li class="nav-item dropdown"><a class="nav-link" href="#">Candlestick</a></li>
            
                                        
                <li class="nav-item"><a class="nav-link" href="#">Beeswax</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Jewel Candles</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Lanterns</a></li>
                <li class="nav-item"><a class="nav-link" href="#">More</a></li>
            </ul>
             <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><img src="images/en-gb.png">&nbsp;&nbsp;Language</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><img src="images/en-gb.png" >&nbsp;&nbsp;English</a></li>
                        <li><a class="dropdown-item" href="#"><img src="images/ar.png" >&nbsp;&nbsp;Arabic</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="fa fa-angle-down">$ Currency</i></a>
                    <ul class="dropdown-menu currency-menu">
                        <li> <button class="currency-select btn btn-link btn-block" type="button" name="EUR">€ Euro</button></li>
                        <li> <button class="currency-select btn btn-link btn-block" type="button" name="GBP">£ Pound Sterling</button></li>
                         <li><button class="currency-select btn btn-link btn-block" type="button" name="USD">$ US Dollar</button> </li>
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
       <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" 
     data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-person-fill"></i> My Account
  </a>

  <ul class="dropdown-menu" aria-labelledby="accountDropdown">
    <li><a class="dropdown-item" href="Register.php">Register</a></li>
    <li><a class="dropdown-item" href="login.php">Login</a></li>
    <li><a class="dropdown-item" href="#">Wish List</a></li>
    <li><a class="dropdown-item" href="#">Shopping Cart</a></li>
    <li><a class="dropdown-item" href="#">Checkout</a></li>
  </ul>
</li>
        </li>
        <li class="nav-item">
        <img src="images/logo.jpg" title="Macand Candles Store" alt="Macand Candles Store" class="img-responsive">&nbsp;&nbsp;&nbsp;
        </li>
      
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
         <li class="nav-item mx-2"><a class="nav-link" href="#"><i class="bi bi-search"></i></a></li>
        <!--<button class="btn btn-outline-success" type="submit">Search</button>-->
        <li><i class="bi bi-basket"></i></li>
      </form>
      </ul>
    </div>
  </div>
</nav>
    </div>
<!--First Carousel-->
<div class="container-fluid">
    <div id=" First-carousel" class="carousel slide" data-bs-ride="carousel"data-bs-interval="1900">
      <div class="carousel-indicators">
         <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1" data-bs-interval="1000"></button>
         <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"data-bs-interval="1000"></button>
      </div>
    <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/main-banner-1-1903x903.jpg" class="d-block w-100 h-25" alt="Please Wait Loading">
    </div>
    <div class="carousel-item">
      <img src="images/main-banner-2-1903x903.jpg" class="d-block w-100 h-25" alt="Please Wait Loading">
    </div>
   
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
    </div>

    <!---transition image-->
    <div class="container">
  <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel"data-bs-interval="3000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      
    <div class="row">
      <div class="col-sm-3">
        <img  class="image"src="images/category-icon5.jpg">
      </div>
      <div class="col-sm-3">
         <img class="image" src="images/category-icon2.jpg">
      </div> 
      <div class="col-sm-3">
        <img  class="image"src="images/category-icon3.jpg">
      </div>  
     <div class ="col-sm-3">
        <img class="image"src="images/category-icon4.jpg">
      </div>
    </div>
    </div>
    <div class="carousel-item">
    
    <div class="row">
    <div class="col-sm-3">
         <img class="image"src="images/category-icon2.jpg">
    </div> 
    <div class="col-sm-3">
        <img class="image"src="images/category-icon3.jpg">
    </div>  
    <div class ="col-sm-3">
        <img class="image"src="images/category-icon4.jpg">
    </div>
    <div class="col-sm-3">
        <img class="image"src="images/category-icon5.jpg">
    </div>
    </div>
    </div>
   </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
    </div>
<!--<div class="pingpong-wrapper">
    <div class="pingpong-track">

        <div class="group">
            <img src="images/category-icon2.jpg">
            <img src="images/category-icon3.jpg">
            <img src="images/category-icon4.jpg">
            <img src="images/category-icon5.jpg">
        </div>

    </div>
</div>-->
    <!--products display--> 

      <div class="container">
<h1>Most Popular Products</h1>
<div class="container">
<div class="tab-head">
<div class="hometab-heading box-heading">Most Popular Products</div>
<div id="tabs" class="htabs">
  <ul class='etabs'>
	<li class='tab'>
					<a href="#tab-latest">New Products</a>
			</li>
	<li class='tab'>
				<a href="#tab-bestseller">Bestseller</a>
			</li>	
	<li class='tab'>
					<a href="#tab-special">Special Products</a>
			</li>
	</ul>
 </div>
</div>
</div>
    </div> 
    <!--Fixed Background-->
    
  <div class="container-fluid h-50">
    <div class="Relax">
      <div class="row" id="Relaxtext">
      <!-- <div class="col-2"></div>-->
<h2 style="color:white;">Relax While You Watch</h2>
<h6 style="color:white;">Lorem Ipsum Is Simply Dummy Text Of The Printing And Typesetting Industry. Lorem Ipsum Has Been The Industry's</h6>
<button type="submit"id="Shop"style="background-color:black;color:White;"><a href="#"style="text-decoration:none;">Shop Now</a></button>
    </div>
  </div>
  </div>
</div>

<!--Featured Products-->

<div class="container-fluid">
  <h1>Featured Products</h1>
</div>
<!--Carousel-->
<div class="container">
 <div id="carousel" class="carousel slide" data-bs-ride="carousel"data-bs-interval="5000">
      <div class="carousel-indicators">
         <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1" data-bs-interval="1000"></button>
         <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"data-bs-interval="1000"></button>
      </div>
    <div class="carousel-inner">
    <div class="carousel-item active">
         
    <div class="row">
      <div class="col-sm-3">
        <img src="images/1-130x87.png" >
      </div>
      <div class="col-sm-3">
         <img src="images/2-130x87.png">
      </div> 
      <div class="col-sm-3">
        <img src="images/3-130x87.png">
      </div>  
     <div class ="col-sm-3">
        <img src="images/4-130x87.png">
      </div>
    </div>
    </div>
    <div class="carousel-item">
    <div class="row">
     
      <div class="col-sm-3">
         <img src="images/2-130x87.png">
      </div> 
      <div class="col-sm-3">
        <img src="images/3-130x87.png">
      </div>  
     <div class ="col-sm-3">
        <img src="images/4-130x87.png">
      </div>
       <div class="col-sm-3">
        <img src="images/5-130x87.png">
      </div>
    </div>
    </div>
    <div class="carousel-item">
    <div class="row">
     <div class="col-sm-3">
        <img src="images/3-130x87.png">
      </div>  
     <div class ="col-sm-3">
        <img src="images/4-130x87.png">
      </div>
       <div class="col-sm-3">
        <img src="images/5-130x87.png">
      </div>
      <div class="col-sm-3">
         <img src="images/6-130x87.png">
      </div> 
    </div>
    </div>
    <div class="carousel-item">
    <div class="row">
       <div class ="col-sm-3">
        <img src="images/4-130x87.png">
      </div>
       <div class="col-sm-3">
        <img src="images/5-130x87.png">
      </div>
      <div class="col-sm-3">
         <img src="images/6-130x87.png">
      </div> 
      <div class="col-sm-3">
        <img src="images/7-130x87.png">
      </div>
    </div>
    </div>
  
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div>
<div class="container-fluid">
  <div class="row">
    <div class="col-6">
     <h2>Latest Blog</h2>


    </div>
    <div class="col-6">
      <div class="Testimonial">
     <h2>Testimonial</h2>
      <div id=" Testimonal-carousel" class="carousel slide" data-bs-ride="carousel"data-bs-interval="1900">
      <div class="carousel-indicators">
         <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1" data-bs-interval="1000"></button>
         <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"data-bs-interval="1000"></button>
      </div>
    <div class="carousel-inner">
    <div class="carousel-item active">
      <img  class="testimonial-image" src="images/user1.jpg"  width="100" height="100">
      <p>Passage of Lorem Ipsum, you need to be sure there isn'tanything embarrassing hidden in Middle of text. All the.</p>
      <div class="title">
      <div class="name"><a href="#"><b>- Jordan Mark</b></a></div>
      </div>
    </div>
    <div class="carousel-item">
      <img  class="testimonial-image" src="images/user2.jpg"  width="100" height="100">
      <p>Passage of Lorem Ipsum, you need to be sure there isn'tanything embarrassing hidden in Middle of text. All the.</p>
      <div class="title">
       <div class="name"><a href="#"><b>- Luies Charls</b></a></div>
      </div>
    </div>
    <div class="carousel-item">
      <img class="testimonial-image" src="images/user3.jpg"  width="100" height="100">
      <p>Passage of Lorem Ipsum, you need to be sure there isn'tanything embarrassing hidden in Middle of text. All the.</p>
      <div class="title">
       <div class="name"><a href="#"><b>- Jecob Goeckno</b></a></div>
      </div>
    </div>
   
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
    </div>
  </div>
</div>
</div>
<!--footer-->
<div>
  </div>
 <?php 
require "footer.php";
?>  

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
  </div>
</body>
</html>
