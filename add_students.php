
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

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO students (name, email, course, age) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $course, $age);
    $stmt->execute();

    // Redirect back to students page
    header("Location: students.php");
    exit();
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
    <h2>Add New Student</h2>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="number" name="age" placeholder="Age" required>

        <button type="submit" name="submit">Add Student</button>
    </form>

    <br>
    <a href="students.php">⬅ Back to Students</a>
</div>

</body>
</html>
