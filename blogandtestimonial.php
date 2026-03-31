<?php
include "db1.php";

// Fetch Blogs (latest 2)
$blog_sql = "SELECT * FROM blogs ORDER BY id DESC LIMIT 2";
$blogs = $conn->query($blog_sql);

// Fetch Testimonials (latest 1)
$test_sql = "SELECT * FROM testimonials ORDER BY id DESC LIMIT 1";
$testimonial = $test_sql_result = $conn->query($test_sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Latest Blog & Testimonials</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* HEADINGS */
.section-title {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 30px;
}

/* BLOG SECTION */
.blog-item {
    display: flex;
    margin-bottom: 40px;
    align-items: center;
}

.blog-img {
    width: 230px;
    height: 200px;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
}

.blog-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Hover overlay icons */
.blog-img:hover .hover-icons {
    opacity: 1;
    transform: scale(1);
}

.hover-icons {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.7);
    display: flex;
    gap: 15px;
    opacity: 0;
    transition: 0.4s ease;
}

.hover-icons i {
    width: 40px;
    height: 40px;
    background:white;
    color: #8a2be2;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Blog Content */
.blog-content {
    margin-left: 25px;
}

.blog-content h4 {
    font-size: 24px;
    font-weight: bold;
}

.blog-content .read-more {
    color: #8a2be2;
    font-weight: bold;
    margin-top: 8px;
    display: inline-block;
}

/* TESTIMONIAL SECTION */
.testimonial-card {
    border: 1px solid #e1e1e1;
    padding: 40px;
    border-radius: 12px;
    text-align: center;
    position: relative;
}

.testimonial-card img.profile {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 4px solid #8a2be2;
}

.testimonial-card p.message {
    font-size: 18px;
    margin-top: 15px;
    font-style: italic;
}

.testimonial-card .name {
    font-size: 20px;
    font-weight: bold;
    margin-top: 10px;
    border-bottom: 3px solid #8a2be2;
    display: inline-block;
}

/* Dots */
.testimonial-dots {
    margin-top: 15px;
}

.testimonial-dots span {
    display: inline-block;
    width: 12px;
    height: 12px;
    background: #c7c7c7;
    border-radius: 50%;
    margin: 0 4px;
}

.testimonial-dots span.active {
    background: #8a2be2;
}

/* Candle image bottom right */
.candles {
    width: 140px;
    position: absolute;
    right: 10px;
    bottom: 10px;
}
.blog-item {
    width: 100%;
    margin-bottom: 30px;
}

.blog-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
    display: block;
}

.blog-title {
    font-size: 22px;
    font-weight: 700;
    margin-top: 10px;
}

.blog-date {
    color: #666;
    font-size: 14px;
    margin-top: 8px;
}

.read-more {
    color: purple;
    font-weight: 600;
    text-decoration: none;
}


</style>

</head>

<body>

<div class="container mt-5">

    <div class="row">

        <!-- LEFT: BLOG -->
        <div class="col-md-6">
            <h2 class="section-title">Latest Blog</h2>

            <?php while ($b = $blogs->fetch_assoc()) { ?>
            <div class="blog-item">

                <!-- Blog Image -->
                <div class="blog-img">
                    <img src="images/<?php echo $b['image']; ?>">
                    <!-- <img src="images/<?php echo htmlspecialchars($b['image']); ?>" alt="Product"> -->
                    <div class="hover-icons">
                        <i class="bi bi-search"></i>
                        <i class="bi bi-link-45deg"></i>
                    </div>
                </div>
                
                
                <!-- Blog Content -->
                <div class="blog-content">
                    <small><?php echo date("Y-m-d", strtotime($b['created_at'])); ?></small>

                    <h4><?php echo $b['title']; ?></h4>

                    <p><?php echo substr($b['description'], 0, 120); ?>...</p>

                    <a href="#" class="read-more">Read More </a>
                </div>
            </div>
            <?php } ?>
        </div>

        <!-- RIGHT: TESTIMONIAL -->
        <div class="col-md-6">
            <h2 class="section-title">Testimonials</h2>

            <div class="testimonial-card">

                <img class="profile" src="images/<?php echo $testimonial['image']; ?>">

                <p class="message">
                    "<?php echo $testimonial['message']; ?>"
                </p>

                <div class="name"><?php echo $testimonial['customer_name']; ?></div>

                <div class="testimonial-dots">
                    <span class="active"></span>
                    <span></span>
                    <span></span>
                </div>

                <img class="candles" src="project/images/candles.png">

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

</body>
</html>


