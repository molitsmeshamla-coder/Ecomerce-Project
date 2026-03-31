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
    
    <h1>Employee List</h1>
 <table class="table table-striped table-success">
  <tr>
       <th scope="col">ID</th>
       <th scope="col">Name</th>
       <th scope="col">Salary</th>
       <th scope="col">&nbsp;</th>
       <th scope="col">&nbsp;</th>
   </tr>
 <?php
  require_once 'db_connect.php';
  $query=mysqli_query($con,"select * from EMP") or die(mysqli_error($con));
  $count=1;//Declare variable
  while($res=mysqli_fetch_array($query))
  {
    //Delete Record
    // DELETE (GET ?del=ID)
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $del = intval($_GET['del']);
    $stmt = mysqli_prepare($con, "DELETE FROM EMP WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $del);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}


     //Edit
    if(isset($_REQUEST['btnEdit'.$count]))
      {
          header("location:updateemp.php?id=".$res[0]);
      }
 ?> 
   <tr>
       <td><?php echo $res[0]?></td>
       <td><?php echo $res['name']?></td>
       <td><?php echo $res['salary']?></td>
       <td><input type="submit" name="btnEdit<?php echo $count?>" id="btnEdit<?php echo $count?>" value="Edit" class="btn btn-outline-success"/></td>
       <td><input type="submit" name="btnDel<?php echo $count?>" id="btnDel<?php echo $count?>" value="Delete" class="btn btn-outline-danger"/></td>
    </tr>
 <?php
    $count++; //increment variable
  }
 ?>
 </table>
</body>
</html>
