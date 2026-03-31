<?php
include "header.php";
include "db1.php";

if (!isset($_GET['id'])) {
    header("Location: blog.php");
    exit;
}

$id = intval($_GET['id']);
$blog = $conn->query("SELECT * FROM blogs WHERE id=$id")->fetch_assoc();
?>
<h2><?= $blog['title']; ?></h2>
<small>Posted on <?= $blog['created_at']; ?></small>
<p><?= $blog['content']; ?></p>

<a href="blog.php">Back to Blog</a>

<?php include "footer.php"; ?>

