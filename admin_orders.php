<?php
//  include "auth.php";
include "db1.php";

// Fetch all orders
$orders = $conn->query("
    SELECT orders1.*, users.firstname AS user_name 
    FROM orders1
    LEFT JOIN users ON orders1.user_id = users.id
    ORDER BY orders1.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="style.css">
      <style>
        .btn{color:black;background-color: blueviolet;}
        .btn:hover{color: white;background-color: black;}
    </style>
</head>
<body>

<h2>Orders List</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Total Amount</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while($o = $orders->fetch_assoc()) { ?>
<tr>
    <td><?= $o['id']; ?></td>
    <td><?= $o['user_name']; ?></td>
    <td>₹<?= $o['total_amount']; ?></td>
    <td><?= $o['status']; ?></td>
    <td><?= $o['created_at']; ?></td>
    <td>
        <a  class="btn btn-sm" href="admin_orderDetails.php?id=<?= $o['id']; ?>">View</a> 
        <a class="btn btn-sm" href="admin_updateOrders.php?id=<?= $o['id']; ?>">Update Status</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>

