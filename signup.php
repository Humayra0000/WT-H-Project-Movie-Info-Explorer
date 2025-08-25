<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm  = $_POST["confirm"];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $_SESSION["registered_user"] = $username;
        $_SESSION["registered_pass"] = $password;

        $message = "Registration successful! <a href='login.php'>Login here</a>";
    }
}
?>
<!DOCTYPE html>

<head>
    <title>Sign Up - Movie Explorer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #141E30, #243B55);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .signup-box {
            background: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.5);
        }
        .signup-box h2 {
            margin-bottom: 20px;
            color: #ff4c29;
        }
        .signup-box input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
        }
        .signup-box button {
            width: 95%;
            padding: 10px;
            background: #ff4c29;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .signup-box button:hover {
            background: #ff703d;
        }
        .msg {
            margin: 10px 0;
            color: #ffcc00;
        }
    </style>
</head>
<body>
    <div class="signup-box">
        <h2>Sign Up </h2>
        <?php
         if ($message != "") { echo "<p class='msg'>$message</p>"; } 
         ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Enter Username" ><br>
            <input type="password" name="password" placeholder="Enter Password" ><br>
            <input type="password" name="confirm" placeholder="Confirm Password"><br>
            <button type="submit">Sign Up</button>
        </form>
        <p>Already have an account? <a href="login.php" style="color:#ff703d;">Login</a></p>
    </div>
</body>
</html>
