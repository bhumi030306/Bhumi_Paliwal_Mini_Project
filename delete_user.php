<?php
include 'db.php';
$id = $_GET['id'];

// Fetch user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id=$id"));

// Archive to deleted_users
$insert = "INSERT INTO deleted_users (name, email, role, location)
           VALUES ('{$user['name']}', '{$user['email']}', '{$user['role']}', '{$user['location']}')";
mysqli_query($conn, $insert);

// Delete from users
mysqli_query($conn, "DELETE FROM users WHERE user_id=$id");

header("Location: admin_dashboard.php");
?>
