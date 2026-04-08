<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// ADD REPORT
if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $grade = $_POST['grade'];
    $term = $_POST['term'];
    $year = $_POST['year'];

    $stmt = $conn->prepare("INSERT INTO report_cards (student_id, course_id, grade, term, year) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iissi", $student_id, $course_id, $grade, $term, $year);

    if($stmt->execute()){
        header("Location: reportcard.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

// DELETE REPORT
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM report_cards WHERE id=$id");
    header("Location: reportcard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Cards - SMS</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 90px auto 30px auto;
            padding: 25px 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2E7D32;
            margin-bottom: 20px;
        }
        form select, form input, form button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }
        form button {
            background: #2E7D32;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        form button:hover {
            background: #1B5E20;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            text-align: left;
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
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
            color: #fff;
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

    <!-- ADD REPORT -->
    <h2>Add Report</h2>
    <form method="POST">

        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php
            $students = $conn->query("SELECT * FROM students ORDER BY name ASC");
            while($s = $students->fetch_assoc()){
                echo "<option value='{$s['id']}'>{$s['name']}</option>";
            }
            ?>
        </select>

        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php
            $courses = $conn->query("SELECT * FROM courses ORDER BY course_name ASC");
            while($c = $courses->fetch_assoc()){
                echo "<option value='{$c['id']}'>{$c['course_name']}</option>";
            }
            ?>
        </select>

        <input type="text" name="grade" placeholder="Grade (A, B, C...)" required>

        <select name="term" required>
            <option value="">Select Term</option>
            <option>First Term</option>
            <option>Second Term</option>
            <option>Third Term</option>
        </select>

        <input type="number" name="year" placeholder="Year (e.g. 2026)" required>

        <button type="submit" name="submit">Add Report</button>
    </form>

    <hr>

    <!-- REPORT TABLE -->
    <h2>Report Cards</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Course</th>
            <th>Grade</th>
            <th>Term</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = $conn->query("
            SELECT report_cards.*, 
                   students.name AS student_name, 
                   courses.course_name 
            FROM report_cards 
            JOIN students ON report_cards.student_id = students.id 
            JOIN courses ON report_cards.course_id = courses.id 
            ORDER BY report_cards.id DESC
        ");

        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['student_name']}</td>
                    <td>{$row['course_name']}</td>
                    <td>{$row['grade']}</td>
                    <td>{$row['term']}</td>
                    <td>{$row['year']}</td>
                    <td>
                        <a href='?delete_id={$row['id']}' 
                           class='action-btn delete'
                           onclick=\"return confirm('Delete this report?');\">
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
