<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.m
in.css" rel="stylesheet">
</head>
<body>
    <?php 
    session_start();
    require_once 'db_connect.php';
     $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnLogin']))
         {
            $uname = trim($_POST['txtUname'] ?? '');
            $password = $_POST['txtPassword'] ?? '';
            if ($uname === '' || $password === '') 
                {
                  $error = "Enter username and password.";
                } else 
                {
                    // Use prepared statement to fetch user by username
                    $stmt = mysqli_prepare($con, "SELECT id, Username, Password FROM registration WHERE Username = ?");
                    mysqli_stmt_bind_param($stmt, "s", $uname);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    if ($row = mysqli_fetch_assoc($result))
                         { 
                           // $row['Password'] is the hashed password
                            if (password_verify($password, $row['Password'])) 
                                {
                                 // Authentication success
                                 $_SESSION['USERNAME'] = $row['Username'];
                                 $_SESSION['USER_ID'] = $row['id'];
                                 mysqli_stmt_close($stmt);
                                mysqli_close($con);
                                header("Location:employee.php");
                                exit;
                               } else
                                {
                                    $error = "Invalid Password.";
                                }
                        } else 
                        {
                             $error = "Invalid User.";
                        }
                  mysqli_stmt_close($stmt);
                }
            }
          mysqli_close($con);
    ?>
<div class="container mt-5">
<div class="row justify-content-md-center">
<div class="col-4 col-lg-4">
<div class="card">
<div class="card-header bg-primary text-white text-center">
<h4>Login</h4></div>
<div class="card-body">
<?php if($error): ?>
<div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="post" action="">
<div class="form-floating mb-3">
<input type="text" name="txtUname" id="txtUname" class="form-control" placeholder="username" required>
<label for="txtUname">Username</label>
</div>
<div class="form-floating mb-3">
<input type="password" name="txtPassword" id="txtPassword" class="form-control" placeholder="Password" required>
<label for="txtPassword">Password</label>
</div>
<input type="submit" name="btnLogin" id="btnLogin" value="Login" class="btn btn-primary float-end"/>
</form>
</div>
</div>
</div>
</div>
</div>
</body>
</html>
