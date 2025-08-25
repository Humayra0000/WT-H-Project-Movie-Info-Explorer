<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Movie Explorer Dashboard</title>
     <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(to right, #141E30, #243B55);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: rgba(0, 0, 0, 0.7);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 0 25px rgba(0,0,0,0.8);
            width: 420px;
        }
        .card h1 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #ff4c29;
        }
        .card p {
            font-size: 16px;
            margin: 10px 0;
        }
        .card a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #ff4c29;
            border-radius: 8px;
            color: white;
            font-weight: bold;
        }
        .card a:hover {
            background: #ff703d;
        }
        
       
    </style>
</head>
<body>
    <div class="card">
        <h2>Welcome to Movie Info Explorer</h2>
        <p><strong>User:</strong> <?php echo $_SESSION["username"]; ?></p>
        <p><strong>Login Time:</strong> <?php echo $_SESSION["login_time"]; ?></p>
        <br>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>

