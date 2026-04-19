<?php
session_start();
require_once "db.php";

$error = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND role='admin' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) === 1){
        $admin = mysqli_fetch_assoc($result);
        if($admin['password'] === $password){
            $_SESSION['user_id'] = (int)$admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['role'] = 'admin';
            header("Location: admin_portal.php");
            exit();
        }
    }
    $error = "Invalid admin credentials";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Drip | Admin Login</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
<div class="neon-bg"></div>
<div class="login-box">
    <h2>Admin Login</h2>
    <?php if($error){ ?><p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login as Admin</button>
    </form>
    <p>New admin? <a href="admin_register.php">Create admin account</a></p>
    <p>User login? <a href="login.php">Go to user login</a></p>
</div>
</body>
</html>