<?php
$pdo = new PDO("mysql:host=localhost;dbname=ecomerce", "root", "");

// Hash the password
$hashed = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
$stmt->execute(["admin", $hashed]);

echo "Admin created!";

