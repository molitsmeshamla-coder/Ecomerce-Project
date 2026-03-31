<?php
include "header.php";
include "db1.php";

$blogs = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC");
?>
<h2>Our Blog</h2>

<?php while($b = $blogs->fetch_assoc()) { ?>
<div class="blog-post">
    <h3><?= $b['title']; ?></h3>
    <small>Posted on <?= $b['created_at']; ?></small>
    <p><?= substr($b['content'],0,200); ?>...</p>
    <a href="blog_view.php?id=<?= $b['id']; ?>">Read More</a>
</div>
<hr>
<?php } ?>

<?php include "footer.php"; ?>

