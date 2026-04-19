<?php
require_once __DIR__ . '/includes/init.php';
if ($ud_user_id <= 0) {
    header('Location: login.php');
    exit;
}

$conn->query('DELETE FROM cart WHERE user_id = ' . $ud_user_id . ' AND product_id NOT IN (SELECT id FROM products)');

$result = $conn->query("
    SELECT cart.quantity, products.price
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = $ud_user_id
");

$total = 0;
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $total += (int) $row['price'] * (int) $row['quantity'];
    }
}

if ($total <= 0) {
    header('Location: cart.php');
    exit;
}

$page_title = 'Checkout · Urban Drip';
require_once __DIR__ . '/includes/header.php';
?>

<section class="ud-section">
    <h1 class="ud-page-title">Checkout</h1>
    <p class="ud-muted">Order total <strong>₹<?php echo number_format($total); ?></strong>. Cash on delivery or online — your call.</p>

    <div class="ud-panel ud-form" style="max-width:520px;margin-top:1.25rem;">
        <form action="place_order.php" method="post">
            <input type="text" name="name" placeholder="Full name" required autocomplete="name">
            <input type="text" name="address" placeholder="Shipping address" required autocomplete="street-address">
            <input type="text" name="phone" placeholder="Phone number" required autocomplete="tel">
            <p class="ud-muted" style="margin:0.5rem 0">Payment</p>
            <label><input type="radio" name="payment" value="cod" required> Cash on delivery</label><br>
            <label><input type="radio" name="payment" value="online"> Pay online</label><br><br>
            <button type="submit" name="place_order" value="1">Place order</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
