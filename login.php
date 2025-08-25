<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if (isset($_SESSION["registered_user"]) && isset($_SESSION["registered_pass"])) {
        if ($username === $_SESSION["registered_user"] && $password === $_SESSION["registered_pass"]) {
            $_SESSION["username"] = $username;
            $_SESSION["login_time"] = date("Y-m-d H:i:s");
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid username or password!";
        }
    } else {
        $message = "No user registered yet. Please <a href='signup.php'>Sign Up</a>";
    }
}
?>
<!DOCTYPE html>
<head>
    <title>Login - Movie Explorer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0d0d0d;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: #1c1c1c;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            width: 320px;
        }
        .login-box h2 {
            margin-bottom: 20px;
            color: #ff4c29;
        }
        .login-box input {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
        }
        .login-box button {
            width: 95%;
            padding: 10px;
            background: #ff4c29;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .login-box button:hover {
            background: #ff703d;
        }
        .error {
            color: #ff6666;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login </h2>
        <?php if ($message != "") { echo "<p class='error'>$message</p>"; } ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Enter Username" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="signup.php" style="color:#ff703d;">Sign Up</a></p>
    </div>
</body>
</html>
