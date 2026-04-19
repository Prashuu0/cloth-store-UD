<?php
$conn = new mysqli("localhost","root","","urbandrip");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Urban Drip | Orders</title>
    <style>
        .orders-container{
            width:90%;
            margin:60px auto;
        }
        .orders-title{
            text-align:center;
            font-size:40px;
            color:red;
            margin-bottom:40px;
        }
        .orders-table{
            width:100%;
            border-collapse:collapse;
            background:rgba(255,255,255,0.05);
            backdrop-filter:blur(10px);
            border-radius:10px;
            overflow:hidden;
        }
        .orders-table th{
            background:black;
            color:red;
            padding:15px;
            font-size:18px;
        }
        .orders-table td{
            padding:15px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,0.1);
        }
        .orders-table tr:hover{
            background:rgba(255,0,0,0.1);
        }
        .status{
            color:lime;
            font-weight:bold;
        }
        .view-btn{
            background:red;
            color:white;
            padding:6px 12px;
            border-radius:5px;
            text-decoration:none;
        }
        .view-btn:hover{
            background:darkred;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo-area">
        <h1>Urban Drip</h1>
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Bag</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="orders.php">Orders</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<div class="orders-container">
    <h1 class="orders-title">Your Orders</h1>

    <table class="orders-table">
        <tr>
            <th>Order ID</th>
            <th>Products</th>
            <th>Total</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("
            SELECT o.id AS order_id, o.total, o.payment_method, o.status, 
                   GROUP_CONCAT(p.name SEPARATOR ', ') AS products
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            GROUP BY o.id
            ORDER BY o.id DESC
        ");

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>";

                echo "<td>
                        <a href='order_details.php?id=".$row['order_id']."' style='color:red; text-decoration:none;'>
                            ".$row['order_id']."
                        </a>
                      </td>";

                echo "<td>".$row['products']."</td>";
                echo "<td>₹".$row['total']."</td>";
                echo "<td>".strtoupper($row['payment_method'])."</td>";
                echo "<td class='status'>".$row['status']."</td>";

                echo "<td>
                        <a href='order_details.php?id=".$row['order_id']."' class='view-btn'>
                            View
                        </a>
                      </td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No orders found.</td></tr>";
        }
        ?>
    </table>
</div>

<footer class="footer">
    <h2>Urban Drip</h2>
    <p>Premium Streetwear Fashion</p>
    <div class="social">
        <a href="#">Instagram</a>
        <a href="#">WhatsApp</a>
        <a href="#">Gmail</a>
    </div>
    <p>© 2026 Urban Drip</p>
</footer>

</body>
</html>