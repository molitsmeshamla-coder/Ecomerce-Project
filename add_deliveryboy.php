<?php 
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO delivery_boys(name, phone, email, password)
                  VALUES('$name','$phone','$email','$pass')");

    echo "<script>alert('Delivery boy added');</script>";
}

?>