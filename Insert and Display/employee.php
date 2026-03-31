<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
</head>
<body>
<?php
  require_once 'db_connect.php';
$con=mysqli_connect("localhost","root","") or die('Connection Error');
mysqli_select_db($con,"employee") or die(mysqli_error($con));
 // Check if the session is not already set
if(!isset($_SESSION))
{
 // Start a new session
session_start();
}
$user="";
 // Check if the session variable "USERNAME" is set
if(isset($_SESSION["USERNAME"]))
{
 // If set, assign its value to the variable $user
$user=$_SESSION["USERNAME"];
}else{
 // If not set, redirect the user to "err.php"
header("location:err.php");
 // Note: It's a good practice to use exit() or die() after header()
 exit(); }
 //Logout button
if(isset($_POST['btnLogout']))
{
 // Set the "USERNAME" session variable to null and then unset it
$_SESSION["USERNAME"]=null;
unset($_SESSION["USERNAME"]);
 // Redirect the user to "Login.php"
header("location:login.php");
exit();
}//insert values using submit button
if(isset($_REQUEST['btnSubmit']))
{
$name=$_POST['txtName'];
$salary=$_POST['txtSalary'];
mysqli_query($con,"INSERT INTO employee.EMP(name,salary) VALUES('$name',$salary)") or die(mysqli_error($con));
}
?>
<div class="container-fluid">
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
 <div class="bg-primary text-white"><p style="text-align:right;"><?php echo $user;?>
 <input type="submit" name="btnLogout" id="btnLogout" value="Logout" class="btn btn-success"/></>
</div>
<h1>Employee List</h1>
<table class="table table-striped table-success">
<tr>
<th scope="col">ID</th>
<th scope="col">Name</th>
<th scope="col">Salary</th>
</tr>
<?php
$query=mysqli_query($con,"select * from EMP") or die(mysqli_error($con));
$count=1; //Declare variable
while($res=mysqli_fetch_array($query))
{
    ?>
<tr>
<td><?php echo $res[0]?></td>
<td><?php echo $res['name']?></td>
<td><?php echo $res['salary']?></td>
</tr>
<?php
$count++; //increment variable
}
?>
</table>
<p>&nbsp; </p>
<div class="card w-50">
<div class="card-header"> <h1 class="card-title">Add New Employee</h1>
</div>
<div class="card-body">
<div class="mb-3">
<label for="formGroupInput" class="form-label">Name</label>
<input type="text" name="txtName" id="txtName" class="form-control" id="formGroupInput" placeholder="EnterName">
</div>
<div class="mb-3">
<label for="formGroupInputsalary" class="form-label">Salary</label>
<input type="number" name="txtSalary" id="txtSalary" class="form-control" id="formGroupInputsalary" placeholder="Enter Salary">
</div>
<input type="submit" name="btnSubmit" id="btnSubmit" value="Submit" class="btn btn-primary" />
</div>
</div>
</form>
<br>
</div>
<?php mysqli_close($con);
?>
</body>
</html>