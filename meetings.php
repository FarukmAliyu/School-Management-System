<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// ADD MEETING
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $participants = $_POST['participants'];

    $stmt = $conn->prepare("INSERT INTO meetings (title, date, time, participants) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $date, $time, $participants);
    $stmt->execute();

    header("Location: meetings.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Meetings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- ADD MEETING -->
    <h2>Schedule Meeting</h2>
    <form method="POST">

        <input type="text" name="title" placeholder="Meeting Title" required>

        <input type="date" name="date" required>

        <input type="time" name="time" required>

        <input type="text" name="participants" placeholder="Participants (e.g. Students, Teachers)" required>

        <button type="submit" name="submit">Schedule</button>
    </form>

    <hr>

    <!-- MEETING TABLE -->
    <h2>Meetings</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Date</th>
            <th>Time</th>
            <th>Participants</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM meetings ORDER BY date DESC, time DESC");

        while($row = $res->fetch_assoc()){

            // Highlight past meetings
            $today = date("Y-m-d");
            $rowStyle = ($row['date'] < $today) ? "style='color:gray;'" : "";

            echo "<tr $rowStyle>
                    <td>{$row['id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>{$row['participants']}</td>
                    <td>
                        <a href='edit_meeting.php?id={$row['id']}' class='action-btn'>Edit</a>
                        <a href='delete_meeting.php?id={$row['id']}' 
                           class='action-btn delete'
                           onclick=\"return confirm('Delete this meeting?');\">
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
