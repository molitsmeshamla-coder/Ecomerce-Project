<?php
include "db1.php";

$result = $conn->query("SELECT * FROM products ORDER BY id ASC");
$products = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$chunks = array_chunk($products, 4); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candle Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; }
        
        /* Heading & Tabs */
        .heading-container { text-align: center; margin: 40px 0;  background: url(images/divider.png) no-repeat center center; }
        .heading-title { font-size: 40px; font-family: 'Playfair Display', serif; }
        .tabs { list-style: none; display: flex; justify-content: center; gap: 30px; margin-bottom: 40px; padding: 0; }
        .tabs li a { text-decoration: none; color: #000; font-weight: bold; }
         .tabs li a:hover{color:blueviolet;}

        /* Product Card Structure */
        .product-card {
            position: relative;
            text-align: center;
            background: #fff;
            border: 1px solid #eee;
            transition: 0.3s;
            overflow: hidden;
        }

        /* Top and Bottom Sections for Purple Hover */
        .card-header, .card-footer {
            padding: 15px;
            transition: 0.4s ease;
            background: #fff;
        }

        /* Hover Effect: Background turns purple, text turns white */
        .product-card:hover .card-header,
        .product-card:hover .card-footer {
            background-color: #800080; /* Purple color */
            color: #fff;
        }

        /* Middle Section: Image (Stays Clear) */
        .img-wrapper {
            position: relative;
            display: block;
            width: 100%;
            overflow: hidden;
        }
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        /* Icons Overlay (Transparent Background) */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: 0.3s ease;
            background: transparent;
        }
        .product-card:hover .overlay { opacity: 1; }

        /* Icon Square Blocks */
        .icon-row { display: flex; gap: 2px; }
        .icon-box {
            background: #000;
            color: #fff;
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }
    
        .icon-box:hover { color: blueviolet; }
        .icon_box a i{color:white;}
        .icon_box a i:hover{color:blueviolet;}
        /* Typography */
        .product-card h3 { font-size: 16px; margin: 0; color: inherit; }
        .stars { color: #FFD700; margin-bottom: 5px; }
        .price { font-weight: bold; color: inherit; }
    </style>
</head>
<body>

<div class="container">
    <div class="heading-container">
        <h2 class="heading-title">Most Popular Products</h2>
    </div>

    <ul class="tabs">
        <li><a href="#">NEW PRODUCTS</a><img src ="images/candle.png"style="padding-left:50px;"></li>
        <li><a href="#">BESTSELLER</a><img src ="images/candle.png"style="padding-left:50px;"></li>
        <li><a href="#">SPECIAL PRODUCTS</a></li>
    </ul>

    <div id="multiCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php 
            $activeClass = 'active';
            foreach ($chunks as $chunk): 
            ?>
            <div class="carousel-item <?php echo $activeClass; ?>">
                <div class="row">
                    <?php foreach ($chunk as $product): ?>
                    <div class="col-md-3">
                        <div class="product-card">
                            <div class="card-header">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            </div>

                            <div class="img-wrapper">
                                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="Product">
                                <div class="overlay">
                                    <div class="icon-row">
                                        <div class="icon-box"><a href="wishlist.php?product_id=<?= $product['id'] ?>"><i class="fa fa-heart"></i></a></div>
                                        <!-- <div class="icon-box"><a href="productView.php?id=<?= $product['id']; ?>" class="btn btn-sm "><i class="fa fa-eye"></i></a></div> -->
                                         <div class="icon-box"><a href="#" class="btn btn-sm" data-bs-toggle="modal"data-bs-target="#productModal"onclick="document.getElementById('productFrame').src='productView.php?id=<?= $product['id']; ?>'"> <i class="fa fa-eye"></i></a></div>
                                         <div class="icon-box"><i class="fa fa-retweet"></i></div>
                                        <div class="icon-box"><a href="AddtoCart.php?id=<?php echo $product['id']; ?>" class="btn"><i class="fa fa-shopping-cart"></i></a></div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="stars">★★★★★</div>
                                <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php $activeClass = ''; endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#multiCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#multiCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Product Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0">
        <iframe id="productFrame" src="" width="100%" height="500" frameborder="0"></iframe>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




