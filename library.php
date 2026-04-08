<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// Handle form submission
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $title, $author, $isbn, $quantity);

    if($stmt->execute()){
        header("Location: library.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Handle delete
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: library.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library - SMS</title>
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
        form input, form button {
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

    <h2>Add New Book</h2>
    <form method="POST" action="">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author" required>
        <input type="text" name="isbn" placeholder="ISBN" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <button type="submit" name="submit">Add Book</button>
    </form>

    <hr>

    <h2>Library Books</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM books ORDER BY id DESC");
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['isbn']}</td>
                    <td>{$row['quantity']}</td>
                    <td>
                        <a href='edit_book.php?id={$row['id']}' class='action-btn'>Edit</a>
                        <a href='?delete_id={$row['id']}' 
                           class='action-btn delete'
                           onclick=\"return confirm('Are you sure you want to delete this book?');\">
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
