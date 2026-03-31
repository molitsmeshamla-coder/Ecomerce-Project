<?php
include "auth.php";
include "db1.php";

$msg = "";

if (isset($_POST['add'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $sql = "INSERT INTO blog(title, content) VALUES('$title','$content')";
    if ($conn->query($sql)) {
        $msg = "Blog added successfully!";
    } else {
        $msg = "Error: ".$conn->error;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Blog Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Blog Post</h2>
<p style="color:green;"><?= $msg ?></p>

<form method="POST" class="form-box">
<label>Title</label>
<input type="text" name="title" required>

<label>Content</label>
<textarea name="content" required></textarea>

<button name="add">Add Blog</button>
</form>

</body>
</html>

