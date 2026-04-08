<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// Handle form submission
if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];
    $payment_date = $_POST['payment_date'];

    $stmt = $conn->prepare("INSERT INTO fees (student_id, amount, status, due_date, payment_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $student_id, $amount, $status, $due_date, $payment_date);

    if($stmt->execute()){
        header("Location: fees.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Handle delete
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM fees WHERE id=$id");
    header("Location: fees.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Fees - SMS</title>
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
            background: #2E7D32;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }
        .action-btn:hover {
            background: #1B5E20;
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

    <h2>Add Fee Payment</h2>
    <form method="POST" action="">
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php
            $students = $conn->query("SELECT * FROM students ORDER BY name ASC");
            while($s = $students->fetch_assoc()){
                echo "<option value='{$s['id']}'>{$s['name']}</option>";
            }
            ?>
        </select>

        <input type="number" name="amount" placeholder="Amount" required>
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="Paid">Paid</option>
            <option value="Unpaid">Unpaid</option>
        </select>
        <input type="date" name="due_date" required>
        <input type="date" name="payment_date">

        <button type="submit" name="submit">Add Fee</button>
    </form>

    <hr>

    <h2>Fees Records</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Payment Date</th>
            <th>Actions</th>
        </tr>
        <?php
        $res = $conn->query("
            SELECT fees.*, students.name 
            FROM fees 
            JOIN students ON fees.student_id = students.id 
            ORDER BY fees.id DESC
        ");
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['amount']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['due_date']}</td>
                    <td>{$row['payment_date']}</td>
                    <td>
                        <a href='edit_fee.php?id={$row['id']}' class='action-btn'>Edit</a>
                        <a href='?delete_id={$row['id']}' 
                           class='action-btn delete'
                           onclick=\"return confirm('Are you sure you want to delete this record?');\">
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
