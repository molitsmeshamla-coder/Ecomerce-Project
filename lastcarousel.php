<?php
include "db1.php";

$sql = "SELECT image FROM carouselimages ORDER BY id ASC";
$res = $conn->query($sql);

$images = [];
while ($row = $res->fetch_assoc()) {
    $images[] = $row['image']; 
}

$chunks = array_chunk($images, 4); // max 4 per slide
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-inner">

        <?php for ($i = 0; $i < 2; $i++): ?>
            <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                <div class="d-flex justify-content-center gap-3">

                    <?php foreach ($chunks[$i] as $img): ?>
                        <img src="images/<?= $img ?>" 
                             style="width:180px; height:120px; object-fit:cover; padding: left 60px;">
                    <?php endforeach; ?>

                </div>
            </div>
        <?php endfor; ?>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button"
            data-bs-target="#myCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#myCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>




