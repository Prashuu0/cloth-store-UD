<?php
session_start();
$conn = new mysqli("localhost","root","","urbandrip");

if($conn->connect_error) die("Connection failed");

$user_id = $_SESSION['user_id'] ?? 0;

if($user_id == 0){
    header("Location: login.php");
    exit;
}

if(isset($_POST['place_order'])){

    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $payment = $conn->real_escape_string($_POST['payment']);
    $cart_result = $conn->query("
        SELECT cart.id, cart.quantity, products.id AS product_id, products.price, products.name, products.stock_quantity
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'
    ");

    if($cart_result->num_rows == 0){
        echo "<script>alert('Your cart is empty');window.location='cart.php';</script>";
        exit;
    }

    $total = 0;
    $products = [];

    while($row = $cart_result->fetch_assoc()){
        $available = (int)$row['stock_quantity'];
        $required = (int)$row['quantity'];
        if ($required > $available) {
            $productName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
            echo "<script>alert('Only $available units left for $productName. Please update bag quantity.');window.location='cart.php';</script>";
            exit;
        }
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
        $products[] = [
            'product_id' => $row['product_id'],
            'quantity' => $row['quantity']
        ];
    }
    $stmt = $conn->prepare("INSERT INTO orders(user_id, total, payment_method, status, name, address, phone) VALUES(?,?,?,?,?,?,?)");
    $status = "Pending";
    $stmt->bind_param("idsssss", $user_id, $total, $payment, $status, $name, $address, $phone);
    if($stmt->execute()){
        $order_id = $stmt->insert_id;
        foreach($products as $p){
            $pid = $p['product_id'];
            $qty = $p['quantity'];
            $conn->query("INSERT INTO order_items(order_id, product_id, quantity) VALUES('$order_id','$pid','$qty')");
            $conn->query("UPDATE products SET stock_quantity = GREATEST(stock_quantity - $qty, 0) WHERE id = '$pid'");
        }
        $conn->query("DELETE FROM cart WHERE user_id='$user_id'");

        header("Location: order_success.php?order_id=" . (int)$order_id);
        exit;
    } else {
        header("Location: checkout.php?error=1");
        exit;
    }

}
?>