<?php session_start();
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = $conn->query("SELECT * FROM delivery_boys WHERE email='$email' LIMIT 1");
    $d = $q->fetch_assoc();

    if($d && password_verify($pass, $d['password'])){
        $_SESSION['delivery_id'] = $d['id'];
        header("location: delivery_dashboard.php");
    } else {
        echo "Invalid Credentials";
    }
}
?>