<?php
include 'db.php'; // your database connection

// Admin credentials
$admin_username = 'admin';
$admin_password = 'adminpass'; // plain password
$admin_pin = '1234';
$admin_email = 'admin@example.com';

// Check if admin already exists
$stmt = $conn->prepare("SELECT * FROM users WHERE role='admin' LIMIT 1");
$stmt->execute();
$admin_exists = $stmt->get_result()->fetch_assoc();

if(!$admin_exists){
    // Hash the password
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

    // Insert admin
    $stmt = $conn->prepare("
        INSERT INTO users 
        (username, first_name, last_name, email, password, role, admin_pin, balance, status) 
        VALUES (?, 'Admin', 'User', ?, ?, 'admin', ?, 0.00, 'active')
    ");
    $stmt->bind_param("ssss", $admin_username, $admin_email, $hashed_password, $admin_pin);

    $stmt->execute(); // silently run, no echo
}
?>
