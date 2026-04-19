<?php
session_start();

$conn = new mysqli("localhost","root","","urbandrip");
if($conn->connect_error) die("Connection failed");

$error = "";

if(isset($_POST['login'])){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if($row['password'] == $password){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            if($row['role'] === 'admin'){
                header("Location: admin_portal.php");
            } else {
                header("Location: index.php");
            }
            exit;

        } else {
            $error = "Incorrect password";
        }
    } else {
        $error = "Email not registered";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Urban Drip | Login</title>
<link rel="stylesheet" href="css/auth.css">
</head>
<body>

<div class="neon-bg"></div>

<div class="login-box">
    <h2>Login</h2>

    <?php if($error) echo "<p>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
</div>

<script src="js/auth.js"></script>
</body>
</html>