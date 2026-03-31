<?php
ob_start(); // Prevent "headers already sent" error
session_start();
include "db1.php";

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['firstname'];

            header("Location: index.php");
            exit;
        } else {
            $message = "Warning: No match for E-Mail Address and/or Password.";
        }
    } else {
        $message = "Warning: No match for E-Mail Address and/or Password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Macand Candles Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f7f7f7; }

.sidebar {
    background: #efeef0;
    height: 100vh;
    color:black;
}

.sidebar a {
    color:black;
    display:block;
    margin:10px 0;
    text-decoration:none;
}

.card-box {
    border:1px solid #ddd;
    padding:20px;
    background:white;
}

.btn-purple {
    background:#7b2cbf;
    border:none;
    padding:10px 20px;
    color:white;
}
.btn-purple:hover {
    background:black;
}

.warning-box {
    background:#f8d7da;
    color:#842029;
    padding:12px;
    border:1px solid #f5c2c7;
    margin-bottom:20px;
    border-radius:5px;
}
</style>
</head>

<body>

<?php require "header.php"; ?> <!-- SAFE location -->

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-3">
            <div class="sidebar">
                <h4 style="background-color: #7b2cbf;">Account</h4>
                <a href="login.php">Login</a>
                <a href="Register.php">Register</a>
                <a href="#">Forgotten Password</a>
                <a href="#">My Account</a>
                <a href="#">Address Book</a>
                <a href="#">Wish List</a>
                <a href="#">Order History</a>
                <a href="#">Downloads</a>
                <a href="#">Recurring Payments</a>
                <a href="#">Reward Points</a>
                <a href="#">Returns</a>
                <a href="#">Transactions</a>
                <a href="#">Newsletter</a>
            </div>
        </div>

        <!-- New Customer -->
        <div class="col-4">
            <h4>Account | Login</h4>

            <?php if ($message != ""): ?>
                <div class="warning-box"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="card-box">
                <h5>New Customer</h5>
                <p>
                    By creating an account you will be able to shop faster,
                    be up to date on an order’s status,
                    and keep track of the orders you have previously made.
                </p>
                <a href="register.php" class="btn btn-purple">CONTINUE</a>
            </div>
        </div>

        <!-- Returning Customer -->
        <div class="col-5">
            <div class="card-box">
                <h5>Returning Customer</h5>
                <p>I am a returning customer</p>

                <form method="POST">
                    <label>E-Mail Address</label>
                    <input type="email" name="email" class="form-control mb-3" required>

                    <label>Password</label>
                    <input type="password" name="password" class="form-control mb-3" required>

                    <a href="#" style="font-size:14px;">Forgotten Password</a>
                    <br><br>

                    <button type="submit" name="login" class="btn btn-purple">LOGIN</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php ob_end_flush(); ?>
