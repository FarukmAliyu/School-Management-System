<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $age = $_POST['age'];

    // Simple validation
    if(empty($name) || empty($email) || empty($course) || empty($age)){
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name,email,course,age) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi", $name, $email, $course, $age);
        if($stmt->execute()){
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Error adding student!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h3>Add New Student</h3>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="course" placeholder="Course" required>
            <input type="number" name="age" placeholder="Age" required>
            <button type="submit" name="submit">Add Student</button>
        </form>
        <br>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
