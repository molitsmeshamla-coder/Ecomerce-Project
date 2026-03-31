<?php
include "db1.php";

// Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Make sure $products is always an array
if($result && $result->num_rows > 0){
    $products = $result->fetch_all(MYSQLI_ASSOC); // convert result to array
} else {
    $products = []; // empty array if no products found
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
   .heading{

    position: relative;
    align-content: center;
    text-align: center;
    font: 400 40px / 38px 'Playfair Display', serif;
    border: medium none;
    display: inline-block;
    width: auto;
    margin: 0 auto 10px;
    padding-left: 500px;
    padding: 25px 10px 25px;
    color: black;
    font-size: 40px;
    letter-spacing: 0.4px;
    text-transform: capitalize !important;
    background: url(images/divider.png) no-repeat center center;
    background-position: calc(50% + 120px) center;
   }
   .Most{
    padding-left: 275px;
   }
body { font-family: Arial, sans-serif; }
.products { display: flex; gap: 20px; flex-wrap: wrap; }
.product { border: 1px solid #ddd; padding: 10px; width: 200px; text-align: center; }
.product img { width: 100%; height: 200px; object-fit: cover; }
.stars { color: gold; }

        </style>

</head>
<body>
    <div class="container">
        <div class="heading">
        <span class="Most">Featured Products</span>
    </div>
     <div id="multiCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php 
    $chunks = array_chunk($products, 4); // 4 products per slide
    $active = 'active';
    foreach($chunks as $chunk): ?>
      <div class="carousel-item <?php echo $active; ?>">
        <div class="row">
    <?php foreach($chunk as $product): ?>
            <div class="col-md-3">
              <div class="card mb-3">
                <img src="images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height:150px; object-fit:cover;">
                <div class="card-body text-center">
                  <h6><?php echo $product['name']; ?></h6>
                  <div class="stars">
                    <?php for($i=1; $i<=5; $i++): ?>
                      <?php echo ($i <= $product['rating']) ? "★" : "☆"; ?>
                    <?php endfor; ?>
                  </div>
                  <p>$<?php echo number_format($product['price'],2); ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php $active = ''; endforeach; ?>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#multiCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#multiCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
  <div class="carousel-caption d-none d-md-block">
  <h5><?php echo $product['name']; ?></h5>
 
  <p>$<?php echo number_format($product['price'],2); ?></p>
</div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
