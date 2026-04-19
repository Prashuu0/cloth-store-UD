<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$conn = new mysqli("localhost","root","","urbandrip");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Users</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body{background:#0a0a0a;color:white;font-family:'Poppins',sans-serif;margin:0;}
.navbar{display:flex;justify-content:space-between;align-items:center;padding:15px 30px;background:rgba(0,0,0,0.9);border-bottom:2px solid red;position:sticky;top:0;z-index:1000;}
.navbar h1{color:red;font-size:26px;letter-spacing:2px;}
.navbar nav a{color:white;text-decoration:none;margin-left:20px;font-weight:500;transition:0.3s;}
.navbar nav a:hover{color:red;}

.container{padding:50px 20px;}
h1{color:red;text-align:center;margin-bottom:30px;}
table{width:100%;border-collapse:collapse;background:rgba(255,255,255,0.05);backdrop-filter:blur(12px);border-radius:12px;overflow:hidden;}
th, td{padding:15px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.1);}
th{background:black;color:red;}
tr:hover{background:rgba(255,0,0,0.1);}
button{padding:8px 14px;border:none;border-radius:8px;background:red;color:white;font-weight:bold;cursor:pointer;transition:0.3s;}
button:hover{background:#ff4500;}
</style>
</head>
<body>

<header class="navbar">
    <h1>Admin Panel</h1>
    <nav>
       <a href="dashboard.php">Dashboard</a>
<a href="products.php">Products</a>
<a href="users.php">Users</a>
<a href="view_orders.php">Orders</a>
<a href="analytics.php">Analytics</a>
<a href="../index.php">Go to Website</a>
<a href="../admin_logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h1>Registered Users</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['role']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>