<?php
if(isset($_POST['assign'])){
    $order_id = $_POST['order_id'];
    $boy_id   = $_POST['delivery_boy_id'];

    $conn->query("INSERT INTO delivery_assignments(order_id, delivery_boy_id)
                  VALUES('$order_id','$boy_id')");

    $conn->query("UPDATE orders SET delivery_status='assigned' WHERE id='$order_id'");

    echo "<script>alert('Order assigned successfully');</script>";
}
?>

Dropdown for selecting delivery boy:
<select name="delivery_boy_id" class="form-control">
    <option>Select Delivery Boy</option>
    <?php
    $boys = $conn->query("SELECT * FROM delivery_boys WHERE status='active'");
    while($b = $boys->fetch_assoc()):
    ?>
    <option value="<?= $b['id'] ?>"><?= $b['name'] ?></option>
    <?php endwhile; ?>
</select>