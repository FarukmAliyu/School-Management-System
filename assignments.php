<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// ADD ASSIGNMENT
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $course_id = $_POST['course_id'];
    $due_date = $_POST['due_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO assignments (title, course_id, due_date, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $title, $course_id, $due_date, $description);

    if($stmt->execute()){
        header("Location: assignments.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

// DELETE ASSIGNMENT
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM assignments WHERE id=$id");
    header("Location: assignments.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assignments - SMS</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f8;
            margin: 0;
        }
        .container {
            max-width: 900px;
            margin: 90px auto;
            padding: 25px 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2E7D32;
        }
        form input, form select, form textarea, form button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        form button {
            background: #2E7D32;
            color: white;
            border: none;
            cursor: pointer;
        }
        form button:hover {
            background: #1B5E20;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f1f1f1;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }
        .action-btn.delete {
            background: #f44336;
        }
        .action-btn.delete:hover {
            background: #c62828;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- ADD FORM -->
    <h2>Add Assignment</h2>
    <form method="POST">

        <input type="text" name="title" placeholder="Assignment Title" required>

        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php
            $courses = $conn->query("SELECT * FROM courses ORDER BY course_name ASC");
            while($c = $courses->fetch_assoc()){
                echo "<option value='{$c['id']}'>{$c['course_name']}</option>";
            }
            ?>
        </select>

        <input type="date" name="due_date" required>

        <textarea name="description" placeholder="Assignment Description"></textarea>

        <button type="submit" name="submit">Add Assignment</button>
    </form>

    <hr>

    <!-- TABLE -->
    <h2>Assignments</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Course</th>
            <th>Due Date</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = $conn->query("
            SELECT assignments.*, courses.course_name 
            FROM assignments 
            JOIN courses ON assignments.course_id = courses.id
            ORDER BY assignments.id DESC
        ");

        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['course_name']}</td>
                    <td>{$row['due_date']}</td>
                    <td>{$row['description']}</td>
                    <td>
                        <a href='?delete_id={$row['id']}' 
                           class='action-btn delete'
                           onclick=\"return confirm('Delete this assignment?');\">
                           Delete
                        </a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
