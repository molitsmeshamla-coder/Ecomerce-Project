<?php 
include "db1.php";
$boys = $conn->query("SELECT * FROM delivery_boys ORDER BY id DESC");
while($d = $boys->fetch_assoc()):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <table>
<tr>
   <td><?= $d['name'] ?></td>
   <td><?= $d['phone'] ?></td>
   <td><?= $d['email'] ?></td>
   <td><?= $d['status'] ?></td>
   <td>
     <a href="edit_delivery_boy.php?id=<?= $d['id'] ?>">Edit</a> |
     <a href="delete_delivery_boy.php?id=<?= $d['id'] ?>">Delete</a>
   </td>
</tr>
  </table>
<?php endwhile; ?>
</body>
</html>

