<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include('../db.php');
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Urban Drip</title>

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #0a0a0a;
    color: white;
}


.navbar {
    display: flex;
    justify-content: space-between;
    padding: 15px 30px;
    background: black;
    border-bottom: 2px solid red;
}

.navbar h2 {
    color: red;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
}

.navbar a:hover {
    color: red;
}


.container {
    padding: 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    background: #111;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 0 10px rgba(255,0,0,0.3);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 20px red;
}

.card h3 {
    color: red;
    font-size: 22px;
}

.card p {
    font-size: 30px;
    margin-top: 10px;
}
</style>

</head>

<body>


<div class="navbar">
    <h2>Urban Drip Admin</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="users.php">Users</a>
        <a href="view_orders.php">Orders</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>


<div class="container">
    <h1>Welcome Admin </h1>

    <div class="cards">
        <div class="card">
            <h3>Total Users</h3>
            <p><?php echo $total_users; ?></p>
        </div>

        <div class="card">
            <h3>Total Products</h3>
            <p><?php echo $total_products; ?></p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p><?php echo $total_orders; ?></p>
        </div>
    </div>
</div>

</body>
</html>