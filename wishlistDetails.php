<?php
include "db1.php";

// Fetch trending products (most saved items)
$sql = "
SELECT products.id, products.name, products.image,
       COUNT(wishlist.product_id) AS total_saved
FROM wishlist
JOIN products ON wishlist.product_id = products.id
GROUP BY wishlist.product_id
ORDER BY total_saved DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Wishlist Analytics</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f4f4;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .caption-text {
            font-size: 15px;
            color: #666;
            margin-bottom: 25px;
        }

        .product-card {
            border-radius: 15px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }

        .product-name {
            font-size: 18px;
            font-weight: 600;
        }

        .saved-count {
            font-size: 22px;
            font-weight: 700;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    
    <div class="page-title">Wishlist</div>
  

    <div class="row g-4">

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { ?>
                
                <div class="col-md-4 col-lg-3">
                    <div class="product-card p-3">
                        
                        <img src="images/<?= $row['image'] ?>" class="product-image" alt="<?= $row['name'] ?>">

                        <div class="product-name mt-3"><?= $row['name'] ?></div>

                        <div class="saved-count mt-2">
                            ❤️ <?= $row['total_saved'] ?> saved
                        </div>
                        <div class="mt-3">
            <a href="AddtoCart.php?product_id=<?= $row['id'] ?>" 
               class="btn btn-primary w-100">
                🛒 Add to Cart
            </a>
        </div>
                    </div>
                </div>

        <?php } 
        } else { ?>

            <p>No wishlist data found.</p>

        <?php } ?>

    </div>
</div>

</body>
</html>


