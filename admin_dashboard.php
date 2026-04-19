<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2c3e50;
            position: fixed;
            color: white;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 15px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        .main {
            margin-left: 220px;
            padding: 20px;
        }

        .card {
            display: inline-block;
            width: 250px;
            padding: 20px;
            margin: 10px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            text-align: center;
        }

        .card h3 {
            margin: 10px 0;
        }

        .topbar {
            background: #3498db;
            padding: 15px;
            color: white;
            text-align: right;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="index.php">Add Product</a>
    <a href="">View Products</a>
    <a href="#">Orders</a>
    <a href="admin_login.php">Users</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        Welcome Admin
    </div>

    <h2>Dashboard</h2>

    <div class="card">
        <h3>50</h3>
        <p>Total Products</p>
    </div>

    <div class="card">
        <h3>20</h3>
        <p>Total Orders</p>
    </div>

    <div class="card">
        <h3>15</h3>
        <p>Users</p>
    </div>

</div>

</body>
</html>