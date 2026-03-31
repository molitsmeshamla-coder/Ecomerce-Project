<?php
// include "auth.php";
include "db1.php";

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .btn{color:black;background-color: blueviolet;}
        .btn:hover{color: white;background-color: black;}
    </style>
</head>
<body>

<h2>Registered Users</h2>
<table border="1" width="100%" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Registration Date</th>
    <th>Action</th>
</tr>

<?php while($u = $users->fetch_assoc()) { ?>
<tr>
    <td><?= $u['id']; ?></td>
    <td><?= $u['firstname']; ?></td>
    <td><?= $u['email']; ?></td>
    <td><?= $u['created_at']; ?></td>
    <td>

    <a href="Edit_user.php?id=<?= $u['id']; ?>" class="btn btn-sm">Edit</a> 
    <a class="btn btn-sm" href="delete_user.php?id=<?= $u['id']; ?>" onclick="return confirm('Delete user?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>
