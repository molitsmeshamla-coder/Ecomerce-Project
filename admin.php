<?php
session_start();
include "db1.php";

$msg = "";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = $conn->query("SELECT * FROM admin_users WHERE username='$user'");

    if ($sql->num_rows > 0) {
        $admin = $sql->fetch_assoc();

        if (password_verify($pass, $admin['password'])) {

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];

            header("Location: dashboard.php");
            exit();

        } else {
            $msg = "Incorrect Password!";
        }
    } else {
        $msg = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Admin Login</h2>

<div class="form-box">

<p style="color:red;"><?php echo $msg; ?></p>

<form method="POST">

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button name="login">Login</button>

</form>
</div>

</body>
</html>
