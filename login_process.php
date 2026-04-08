<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Simple login without hashing
$sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid username or password";
    header("Location: login.php");
    exit();
}
?>
