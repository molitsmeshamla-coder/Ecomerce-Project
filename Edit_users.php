<?php
include "db1.php";

if (!isset($_GET['id'])) {
    die("User ID missing.");
}

$id = $_GET['id'];

// Fetch existing user details
$user = $conn->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// When form submitted
if (isset($_POST['update'])) {

    $firstname = $_POST['firstname'];
    $email = $_POST['email'];

    $update = $conn->query("UPDATE users SET firstname='$firstname', email='$email' WHERE id=$id");

    if ($update) {
        echo "<script>alert('User updated successfully'); window.location='manage_users.php';</script>";
    } else {
        echo "Error updating user: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">
    <label>Name</label><br>
    <input type="text" name="firstname" value="<?= $user['firstname']; ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $user['email']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
