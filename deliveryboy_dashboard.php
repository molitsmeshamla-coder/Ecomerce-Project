<?php
session_start();
$id = $_SESSION['delivery_id'];

$orders = $conn->query("
    SELECT o.id, o.customer_name, o.address, a.status 
    FROM delivery_assignments a
    JOIN orders o ON o.id = a.order_id
    WHERE a.delivery_boy_id='$id'
");

while($o = $orders->fetch_assoc()):
?>
<div class="card">
  <h4>Order #<?= $o['id'] ?></h4>
  <p><?= $o['customer_name'] ?></p>
  <p><?= $o['address'] ?></p>

  <form method="post" action="update_status.php">
      <input type="hidden" name="order_id" value="<?= $o['id'] ?>">

      <select name="status" class="form-select">
          <option value="picked">Picked Up</option>
          <option value="on_the_way">On the Way</option>
          <option value="delivered">Delivered</option>
      </select>

      <button type="submit" class="btn btn-primary mt-2">Update</button>
  </form>
</div>
<?php endwhile; ?>
