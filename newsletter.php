<?php
include "db1.php";

$msg = "";

if (isset($_POST['subscribe'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $check = mysqli_query($conn, "SELECT * FROM newsletter WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $msg = "You are already subscribed!";
    } else {
        mysqli_query($conn, "INSERT INTO newsletter(email) VALUES('$email')");
        $msg = "Subscribed successfully!";
    }
}
?>
<!-- <div class="newsletter">
    <h3>Subscribe to our Newsletter</h3>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button name="subscribe">Subscribe</button>
    </form>
    <p style="color:green;"><?= $msg ?></p>
</div> -->

