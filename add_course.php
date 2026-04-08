<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// Handle form submission
if(isset($_POST['submit'])){
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO courses (course_name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $course_name, $description);

    if($stmt->execute()){
        header("Location: courses.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add New Course</h2>
    <form method="POST" action="">
        <input type="text" name="course_name" placeholder="Course Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit" name="submit">Add Course</button>
    </form>
    <a href="courses.php">Back to Courses</a>
</div>
</body>
</html>
