<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    require_once'db_connect.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username']?? '');
$password = $_POST['password'] ?? '';
$fullname = trim($_POST['fullname'] ?? '');
if ($username === '' || $password === '') {
    $msg = "Username and password required.";
} else {
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($con, "INSERT INTO registration (Username, Password, Fullname) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $fullname);
if (@mysqli_stmt_execute($stmt)) {
$msg = "User created successfully. You can now login.";
} else {
$msg = "Error: " . mysqli_error($con);
}
mysqli_stmt_close($stmt);
}
}
mysqli_close($con);
?>
<h2>Register (create test user)</h2>
<?php if (!empty($msg)) echo '<p>' . htmlspecialchars($msg) . '</p>'; ?>
<form method="post" action="">
<label>Username: <input type="text" name="username" required></label>
<br>
<label>Password: <input type="password" name="password" required></l
abel><br>
<label>Full name: <input type="text" name="fullname"></label><br>
<button type="submit">Register</button>
</form>
<p>After creating user, go to <a href="login.php">Login</a>.</p>
</body>
</html>

