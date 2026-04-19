<?php
session_start();
$conn = new mysqli("localhost","root","","urbandrip");
if($conn->connect_error) die("Connection failed");

if(isset($_POST['register'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $error = "Email already exists";
    } else {
        $conn->query("INSERT INTO users(name,email,password,role) VALUES('$name','$email','$password','user')");
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['role'] = 'user';
        header("Location:index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Urban Drip | Register</title>
<link rel="stylesheet" href="css/auth.css">
</head>
<body>

<div class="neon-bg"></div>

<div class="register-box">
    <h2>Create Account</h2>

    <?php if(isset($error)) echo "<p>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have account? <a href="login.php">Login</a></p>
</div>

<script src="js/auth.js"></script>
</body>
</html>