<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// Fetch counts
$student_count = $conn->query("SELECT id FROM students")->num_rows;
$course_count = $conn->query("SELECT id FROM courses")->num_rows;
$books_count = $conn->query("SELECT id FROM books")->num_rows;
$fees_pending = $conn->query("SELECT id FROM fees WHERE status='Unpaid'")->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Management Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }

        /* Navbar */
        .navbar {
            height: 60px;
            background: #2E7D32;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 25px;
            position: fixed;
            top: 0;
            width: 100%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .navbar h1 { font-size: 22px; font-weight: 600; }
        .navbar a { color: white; text-decoration: none; font-weight: bold; background: #1B5E20; padding: 8px 15px; border-radius: 8px; transition: 0.3s; }
        .navbar a:hover { background: #145214; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: 240px;
            height: calc(100% - 60px);
            background: #2E7D32;
            color: white;
            padding-top: 20px;
            overflow-y: auto;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            padding: 14px 25px;
            margin: 5px 0;
            border-radius: 8px;
            transition: 0.3s;
        }
        .sidebar a:hover { background: #1B5E20; }

        /* Main */
        .main {
            margin-left: 240px;
            padding: 100px 30px 30px 30px;
        }

        /* Cards */
        .cards { display: flex; flex-wrap: wrap; gap: 25px; margin-bottom: 40px; }
        .card {
            flex: 1;
            min-width: 200px;
            background: linear-gradient(135deg, #fff, #fff);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }

        /* Card Colors */
        .card.students { background: linear-gradient(135deg, #4caf50, #81c784); color: white; }
        .card.courses { background: linear-gradient(135deg, #2196f3, #64b5f6); color: white; }
        .card.books { background: linear-gradient(135deg, #ff9800, #ffb74d); color: white; }
        .card.fees { background: linear-gradient(135deg, #f44336, #e57373); color: white; }

        .card i { font-size: 36px; }
        .card div { text-align: right; }
        .card h3 { margin-bottom: 8px; font-size: 16px; }
        .card p { font-size: 22px; font-weight: 600; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; font-weight: 600; }
        tr:hover { background: #f0f9ff; }

        /* Section Titles */
        h2 { margin-bottom: 20px; color: #2E7D32; }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h1>Admin Dashboard</h1>
    <a href="logout.php">Logout</a>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="dashboard.php"><i class='bx bx-home'></i> Dashboard</a>
    <a href="students.php"><i class='bx bx-user'></i> Students</a>
    <a href="course.php"><i class='bx bx-book'></i> Courses</a>
    <a href="library.php"><i class='bx bx-library'></i> Library</a>
    <a href="fees.php"><i class='bx bx-money'></i> School Fees</a>
    <a href="reportcard.php"><i class='bx bx-spreadsheet'></i> Report Cards</a>
    <a href="gradebook.php"><i class='bx bx-line-chart'></i> Gradebook</a>
    <a href="assignments.php"><i class='bx bx-task'></i> Assignments</a>
    <a href="meetings.php"><i class='bx bx-calendar'></i> Meetings</a>
</div>

<!-- Main Content -->
<div class="main">
    <h2>Welcome, <?= $_SESSION['admin'] ?></h2>

    <!-- Dashboard Cards -->
    <div class="cards">
        <div class="card students">
            <i class='bx bx-user'></i>
            <div>
                <h3>Total Students</h3>
                <p id="students-count"><?= $student_count ?></p>
            </div>
        </div>
        <div class="card courses">
            <i class='bx bx-book-alt'></i>
            <div>
                <h3>Total Courses</h3>
                <p id="courses-count"><?= $course_count ?></p>
            </div>
        </div>
        <div class="card books">
            <i class='bx bx-library'></i>
            <div>
                <h3>Books in Library</h3>
                <p id="books-count"><?= $books_count ?></p>
            </div>
        </div>
        <div class="card fees">
            <i class='bx bx-money'></i>
            <div>
                <h3>Fees Pending</h3>
                <p id="fees-count"><?= $fees_pending ?></p>
            </div>
        </div>
    </div>

    <!-- Recent Students Table -->
    <h2>Recent Students</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Age</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['course']}</td>
                    <td>{$row['age']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<script>
    // Animated Counter
    function animateCount(id) {
        const el = document.getElementById(id);
        const target = +el.innerText;
        let count = 0;
        const step = Math.ceil(target / 100);
        const interval = setInterval(() => {
            count += step;
            if(count >= target){
                el.innerText = target;
                clearInterval(interval);
            } else {
                el.innerText = count;
            }
        }, 15);
    }

    animateCount("students-count");
    animateCount("courses-count");
    animateCount("books-count");
    animateCount("fees-count");
</script>

</body>
</html>
