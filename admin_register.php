<?php
session_start();
require_once "db.php";

$error = "";
if(isset($_POST['register'])){
    $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
    $email = $conn->real_escape_string(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if($name === '' || $email === '' || $password === ''){
        $error = "All fields are required";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email='$email' LIMIT 1");
        if($check && $check->num_rows > 0){
            $error = "Email already exists";
        } else {
            $conn->query("INSERT INTO users(name,email,password,role) VALUES('$name','$email','$password','admin')");
            $_SESSION['user_id'] = (int)$conn->insert_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'admin';
            header("Location: admin_portal.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Urban Drip | Admin Register</title>
<link rel="stylesheet" href="css/auth.css">
</head>
<body>
<div class="neon-bg"></div>
<div class="register-box">
    <h2>Create Admin Account</h2>
    <?php if($error){ ?><p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Admin Name" required>
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register Admin</button>
    </form>
    <p>Already admin? <a href="admin_login.php">Admin login</a></p>
</div>
</body>
</html>
