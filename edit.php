<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

$id = $_GET['id'] ?? null;
if(!$id){
    header("Location: dashboard.php");
    exit();
}

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if(!$student){
    header("Location: dashboard.php");
    exit();
}

// Handle update
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=?, age=? WHERE id=?");
    $stmt->bind_param("sssii", $name, $email, $course, $age, $id);
    if($stmt->execute()){
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error updating student!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h3>Edit Student</h3>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Name" value="<?=htmlspecialchars($student['name'])?>" required>
            <input type="email" name="email" placeholder="Email" value="<?=htmlspecialchars($student['email'])?>" required>
            <input type="text" name="course" placeholder="Course" value="<?=htmlspecialchars($student['course'])?>" required>
            <input type="number" name="age" placeholder="Age" value="<?=htmlspecialchars($student['age'])?>" required>
            <button type="submit" name="submit">Update Student</button>
        </form>
        <br>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
