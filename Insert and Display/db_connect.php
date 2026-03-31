<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $DB_HOST = 'localhost';
    $DB_USER = 'root';
    $DB_PASS ='';
    $DB_NAME = 'employee';  
    $con = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if (!$con) {
                 die('Connection error: ' . mysqli_connect_error());
               }
    ?>
</body>
</html>
