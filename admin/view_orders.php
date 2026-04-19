<?php
session_start();
$conn = new mysqli("localhost","root","","urbandrip");
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
$result = $conn->query("SELECT orders.*, users.name AS user_name FROM orders  LEFT JOIN users ON orders.user_id = users.id ORDER BY orders.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | View Orders</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {background:#0a0a0a; color:white; font-family:Poppins,sans-serif;}
        .navbar {background:rgba(0,0,0,0.7);}
        h1 {text-align:center; color:red; margin-top:30px; margin-bottom:20px;}
        table {width:90%; margin:auto; border-collapse:collapse; background:rgba(255,255,255,0.05); border-radius:10px; overflow:hidden;}
        th, td {padding:15px; text-align:center; border-bottom:1px solid rgba(255,255,255,0.1);}
        th {background:black; color:red; font-size:18px;}
        tr:hover {background:rgba(255,0,0,0.1);}
        .status {color:lime; font-weight:bold;}
        .products-list {text-align:left;}
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo-area">
        <img src="../images/logo.png" class="logo">
        <h1>Urban Drip Admin</h1>
    </div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="analytics.php">Analytics</a>
        <a href="view_orders.php">Orders</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<h1>All Orders</h1>

<table>
    <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Products</th>
        <th>Total (₹)</th>
        <th>Payment</th>
        <th>Status</th>
        <th>Order Date</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td class="products-list">
                <?php 
                $products = json_decode($row['products'], true);
                foreach($products as $p){
                    $pid = $p['product_id'];
                    $qty = $p['quantity'];
                    $prod = $conn->query("SELECT name FROM products WHERE id='$pid'")->fetch_assoc();
                    echo htmlspecialchars($prod['name'])." × ".$qty."<br>";
                }
                ?>
            </td>
            <td>₹<?php echo $row['total']; ?></td>
            <td><?php echo ucfirst($row['payment_method']); ?></td>
            <td class="status"><?php echo $row['status']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>