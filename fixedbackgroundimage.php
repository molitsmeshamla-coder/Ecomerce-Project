<?php
$connect = new mysqli("localhost", "root", "", "ecomerce");

$sql = "SELECT image_name FROM background WHERE id = 1";
$result = $connect->query($sql);
$row = $result->fetch_assoc();

$bgImage = "uploads/" . $row['image_name']; // Full path
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
    background: url('<?php echo $bgImage; ?>') no-repeat center center fixed;
    background-size: cover;
    }
</style>
</head>
<body>
   <div class="container-fluid h-50">
    <div class="Relax">
      <div class="row" id="Relaxtext">
      <!-- <div class="col-2"></div>-->
<h2 style="color:white;">Relax While You Watch</h2>
<h6 style="color:white;">Lorem Ipsum Is Simply Dummy Text Of The Printing And Typesetting Industry. Lorem Ipsum Has Been The Industry's</h6>
<button type="submit"id="Shop"style="background-color:black;color:White;"><a href="#"style="text-decoration:none;">Shop Now</a></button>
    </div>
  </div>
  </div>
</div>   
</body>
</html>

