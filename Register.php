<?php
include "db1.php";
require "header.php";

$message = "";

if (isset($_POST['submit'])) {
    $firstname  = $_POST['firstname'];
    $lastname   = $_POST['lastname'];
    $email      = $_POST['email'];
    $telephone  = $_POST['telephone'];
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $confirm    = $_POST['confirm'];
    $subscribe  = $_POST['subscribe'];

    if ($_POST['password'] !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(firstname, lastname, email, telephone, password, subscribe) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $firstname, $lastname, $email, $telephone, $password, $subscribe);

        if ($stmt->execute()) {
            $message = "Registration Successful!";
        } else {
            $message = "Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Macand Candles Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>
       a{
      text-decoration: none;
      color:black;
    }
    a:hover{
        color:blueviolet
    }
    body { background:#f2f2f2; }

    .sidebar {

    background: #efeef0;
    color: black;
    padding: 25px;
    height: 100%;
    margin-left: 90px; 
    }

    .sidebar a { color:black; text-decoration:none; display:block; margin:10px 0; }

    .form-container {
       margin-left: 280px;
       padding: 40px;
       background: white;
       width: 70%;
    }

    input[type=text], input[type=email], input[type=password] {
         height: 30px;
    }
    .required{
        color:red
    }
    .form-container{
    padding: 40px;
    background: white;
    width: 100%;       /* take full col-8 width */
    margin-left: 0;    /* remove big gap */
}
    
    </style>
</head>

<body>
<div class="container-fluid mt-4">
    <div class="row">

        <!-- Sidebar (col-4) -->
        <div class="col-4">
            <div class="sidebar">
                <h4 style="background-color: #7b2cbf; color:white; padding:10px;">Account</h4>
                <a href="login.php">Login</a>
                <a href="Register.php">Register</a>
                <a href="#">Forgot Password</a>
                <a href="#">My Account</a>
                <a href="#">Address Book</a>
            </div>
        </div>

        <!-- Form Container (col-8) -->
        <div class="col-8">
            <div class="form-container">

                <h3>Register Account</h3>
                <p>If you already have an account, please login at the 
                    <a href="login.php">login page</a>
                </p>

                <?php if ($message != ""): ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
                <?php endif; ?>

                <form method="POST">

                    <h5>Your Personal Details</h5>

                    <label>First Name *</label>
                    <input type="text" name="firstname" class="form-control" required><br>

                    <label>Last Name *</label>
                    <input type="text" name="lastname" class="form-control" required><br>

                    <label>E-Mail *</label>
                    <input type="email" name="email" class="form-control" required><br>

                    <label>Telephone *</label>
                    <input type="text" name="telephone" class="form-control" required><br>

                    <h5>Your Password</h5>

                    <label>Password *</label>
                    <input type="password" name="password" class="form-control" required><br>

                    <label>Confirm Password *</label>
                    <input type="password" name="confirm" class="form-control" required><br>

                    <h5>Newsletter</h5>

                    <label>Subscribe</label>
                    &nbsp;<input type="radio" name="subscribe" value="Yes"> Yes &nbsp;
                    <input type="radio" name="subscribe" value="No" checked> No
                    <br><br>

                    <input type="checkbox" required> I agree to the Privacy Policy
                    <br><br>

                    <button type="submit" name="submit" class="btn btn-primary"
                        style="background:#7b2cbf; border:none;">
                        CONTINUE
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

<div class="container-fluid">
    <?php 
include "footer.php";
?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
</body>
</html>
