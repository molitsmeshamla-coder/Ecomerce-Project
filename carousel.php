<?php
$connect = new mysqli("localhost", "root", "", "ecomerce");

$sql = "SELECT * FROM carousel_images LIMIT 2"; // Only get 2 images
$result = $connect->query($sql);

// Convert 2 images into array
$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row['image_path'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two Image Carousel</title>
    

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">

    <?php if (count($images) == 2) { ?>

    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
        </div>

        <!-- Images -->
        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="<?= $images[0] ?>" class="d-block w-100" style="height:400px; object-fit:cover;">
            </div>

            <div class="carousel-item">
                <img src="<?= $images[1] ?>" class="d-block w-100" style="height:400px; object-fit:cover;">
            </div>

        </div>

        <!-- Controls -->
        <!-- <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button> -->

    </div>

    <?php } else { ?>
        <p>Please add **exactly two images** in the database.</p>
    <?php } ?>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>



