<?php
include "auth.php";
include "db1.php";

$blogs = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Blogs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Blog Posts</h2>

<table border="1" cellpadding="10" width="100%">
<tr>
<th>ID</th>
<th>Title</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($b = $blogs->fetch_assoc()) { ?>
<tr>
<td><?= $b['id']; ?></td>
<td><?= $b['title']; ?></td>
<td><?= $b['created_at']; ?></td>
<td>
<a href="edit_blog.php?id=<?= $b['id']; ?>">Edit</a> | 
<a href="delete_blog.php?id=<?= $b['id']; ?>" onclick="return confirm('Delete?');">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>

