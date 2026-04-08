<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - SMS</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* Fullscreen background with gradient */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2E7D32, #81C784);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Login container */
        .login-box {
            background: #fff;
            padding: 45px 35px;
            border-radius: 15px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
            width: 380px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .login-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(0,0,0,0.35);
        }

        /* Heading */
        .login-box h2 {
            margin-bottom: 35px;
            color: #2E7D32;
            font-size: 26px;
            font-weight: 600;
        }

        /* Inputs */
        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 14px 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: border 0.3s, box-shadow 0.3s;
        }

        .login-box input[type="text"]:focus,
        .login-box input[type="password"]:focus {
            border-color: #2E7D32;
            box-shadow: 0 0 8px rgba(46,125,50,0.3);
            outline: none;
        }

        /* Button */
        .login-box button {
            width: 100%;
            padding: 14px;
            background: #2E7D32;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            transition: background 0.3s, transform 0.2s;
        }

        .login-box button:hover {
            background: #1B5E20;
            transform: translateY(-2px);
        }

        /* Error message */
        .error {
            color: #f44336;
            background: #ffe6e6;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
        }

        /* Footer */
        .footer {
            margin-top: 25px;
            font-size: 14px;
            color: #555;
        }

        /* Optional icon above heading */
        .login-box i {
            font-size: 50px;
            color: #2E7D32;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <i class='bx bx-shield-quarter'></i>
    <h2>Admin Login</h2>

    <?php
    if(isset($_SESSION['error'])) {
        echo "<div class='error'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
    }
    ?>

    <form method="POST" action="login_process.php">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
    </form>

    <div class="footer">
        Student Management System
    </div>
</div>

</body>
</html>
