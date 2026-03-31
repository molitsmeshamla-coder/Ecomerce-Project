<?php
include "header.php";

$connect = new mysqli("localhost", "root", "", "ecomerce");

// Upload Image
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    $filename = "uploads/" . time() . "_" . $_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], $filename);

    $connect->query("INSERT INTO carousel_images (image_path) VALUES ('$filename')");

    echo "<p style='color:green;'>Image uploaded successfully!</p>";
}

// Delete Image
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $result = $connect->query("SELECT image_path FROM carousel_images WHERE id = $id");
    $row = $result->fetch_assoc();
    if (file_exists($row['image_path'])) {
        unlink($row['image_path']);
    }

    $connect->query("DELETE FROM carousel_images WHERE id = $id");

    header("Location: carouselupload.php");
    exit;
}

// Edit Image (Replace)
if (isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];

    if ($_FILES['new_image']['error'] == 0) {

        $new_name = "uploads/" . time() . "_" . $_FILES['new_image']['name'];
        move_uploaded_file($_FILES['new_image']['tmp_name'], $new_name);

        // Delete old file
        $old = $connect->query("SELECT image_path FROM carousel_images WHERE id=$id")->fetch_assoc();
        if (file_exists($old['image_path'])) {
            unlink($old['image_path']);
        }

        $connect->query("UPDATE carousel_images SET image_path='$new_name' WHERE id=$id");

        header("Location: carouselupload.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carousel Image Manager</title>

    <style>
        .img-box {
            width: 200px;
            height: 120px;
            overflow: hidden;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
        .img-box img {
            width: 100%;
        }
        .table-img {
            width: 150px;
        }
    </style>
</head>
<body>

<h2>Upload Carousel Image</h2>

<form action="" method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit">Upload</button>
</form>

<hr>

<h2>Uploaded Carousel Images</h2>

<table border="1" width="80%" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php
$result = $connect->query("SELECT * FROM carousel_images ORDER BY id DESC");
while ($row = $result->fetch_assoc()):
?>
<tr>
    <td><?php echo $row['id']; ?></td>

    <td>
        <div class="img-box">
            <img src="<?php echo $row['image_path']; ?>">
        </div>
    </td>

    <td>
        <!-- Edit Form -->
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
            <input type="file" name="new_image" required>
            <button type="submit">Replace</button>
        </form>
    </td>

    <td>
        <a href="carouselupload.php?delete=<?php echo $row['id']; ?>" 
           onclick="return confirm('Delete this image?');">
            Delete
        </a>
    </td>

</tr>
<?php endwhile; ?>

</table>

</body>
</html>

