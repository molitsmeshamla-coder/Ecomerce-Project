<?php
$connect = new mysqli("localhost", "root", "", "ecomerce");

// Fetch exactly 4 images
$sql = "SELECT * FROM rotating_images ORDER BY id ASC LIMIT 4";
$result = $connect->query($sql);

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row['image_path'];
}

if (count($images) != 4) {
    die("Please insert EXACTLY 4 images in the database.");
}

// Create rotated order: 2,3,4,1
$rotated = array_merge(array_slice($images, 1), array_slice($images, 0, 1));

/* TEXT FOR EACH IMAGE */
$texts = [
    "NEW!<br>SCENTED CANDLE",
    "NEW!<br>JEWEL CANDLE",
    "NEW!<br>BEEWAX CANDLE",
    "NEW!<br>LATERNS CANDLE",
     "NEW!<br>BEANPODE CANDLE"
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Hover Carousel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .four-img-slide {
            gap: 15px;
            width: 100%;
            justify-content: space-between;
        }

        /* Card container */
        .hover-card {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            border-radius: 10px;
        }

        /* Image */
        .hover-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s ease;
        }

        /* DARK TRANSPARENT OVERLAY */
        .hover-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0);
            transition: 0.4s ease;
            pointer-events: none;
        }

        /* Center text */
        .hover-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            opacity: 0;
            transition: 0.4s ease;
            color: white;
        }

        .hover-content h3 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        /* Purple underline */
        .underline {
             display: block; 
             width: 60px; 
             height: 3px; 
             background: #7a00ff; /* purple */
              margin: 10px auto 0; 
            }

        /* Hover Effects */
        .hover-card:hover img {
            transform: scale(1.12);
        }

        .hover-card:hover::after {
            background: rgba(0,0,0,0.55);
        }

        .hover-card:hover .hover-content {
            opacity: 1;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div id="fourCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="d-flex four-img-slide">
                    <?php foreach ($images as $i => $img): ?>
                        <div class="hover-card">
                            <img src="<?= $img ?>" alt="">
                            <div class="hover-content">
                                <h3><?= $texts[$i] ?></h3>
                                <span class="underline"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Slide 2 (rotated images matching same text order) -->
            <div class="carousel-item">
                <div class="d-flex four-img-slide">
                    <?php foreach ($rotated as $i => $img): ?>
                        <div class="hover-card">
                            <img src="<?= $img ?>" alt="">
                            <div class="hover-content">
                                <h3><?= $texts[$i] ?></h3>
                                <span class="underline"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


