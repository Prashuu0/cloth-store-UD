<?php
require_once __DIR__ . '/includes/init.php';
if ($ud_user_id <= 0) {
    header('Location: login.php');
    exit;
}

$conn->query('DELETE FROM cart WHERE user_id = ' . $ud_user_id . ' AND product_id NOT IN (SELECT id FROM products)');

if (isset($_POST['update_cart'])) {
    if (!empty($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $cart_id => $quantity) {
            $cart_id = (int) $cart_id;
            $quantity = (int) $quantity;
            if ($quantity > 0) {
                $stockRes = $conn->query("SELECT products.stock_quantity AS stock FROM cart JOIN products ON products.id = cart.product_id WHERE cart.id = $cart_id AND cart.user_id = $ud_user_id LIMIT 1");
                $stockRow = $stockRes ? $stockRes->fetch_assoc() : null;
                $stock = $stockRow ? (int)$stockRow['stock'] : 0;
                $finalQty = min($quantity, max(0, $stock));
                if ($finalQty > 0) {
                    $conn->query("UPDATE cart SET quantity = $finalQty WHERE id = $cart_id AND user_id = $ud_user_id");
                } else {
                    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $ud_user_id");
                }
            } else {
                $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $ud_user_id");
            }
        }
    }
}
if (isset($_POST['remove_item'])) {
    $removeId = (int)($_POST['remove_item'] ?? 0);
    if ($removeId > 0) {
        $conn->query("DELETE FROM cart WHERE id = $removeId AND user_id = $ud_user_id");
    }
}

$result = $conn->query("
    SELECT cart.id AS cart_id, products.id AS product_id, products.name, products.price, products.image, products.stock_quantity, cart.quantity
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = $ud_user_id
");

$total = 0;
$page_title = 'Your bag · Urban Drip';
require_once __DIR__ . '/includes/header.php';
?>

<section class="ud-section">
    <h1 class="ud-page-title">Your bag</h1>
    <p class="ud-muted">Review items before checkout. Quantities update when you click update.</p>

    <form method="post" class="ud-panel" style="margin-top:1.25rem;">
        <?php if (!$result || $result->num_rows === 0) { ?>
            <p class="ud-muted">Your bag is empty. <a href="index.php#shop">Continue shopping</a>.</p>
        <?php } else { ?>
            <?php
            while ($row = $result->fetch_assoc()) {
                $subtotal = (int) $row['price'] * (int) $row['quantity'];
                $total += $subtotal;
                $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                $imgUrl = htmlspecialchars(ud_image_url($row['image'] ?? ''), ENT_QUOTES, 'UTF-8');
                ?>
            <div class="ud-cart-row">
                <img src="<?php echo $imgUrl; ?>" alt="">
                <div>
                    <h3><?php echo $name; ?></h3>
                    <div class="ud-muted">₹<?php echo number_format((int) $row['price']); ?> each</div>
                    <div class="ud-muted">Stock left: <?php echo max(0, (int)$row['stock_quantity']); ?></div>
                </div>
                <div class="ud-qty">
                    <label><span class="ud-muted" style="font-size:0.75rem;">Qty</span><br>
                    <input type="number" name="qty[<?php echo (int) $row['cart_id']; ?>]" value="<?php echo (int) $row['quantity']; ?>" min="0" max="<?php echo max(0, (int)$row['stock_quantity']); ?>"></label>
                </div>
                <div class="ud-price-cell ud-price">₹<?php echo number_format($subtotal); ?></div>
                <div>
                    <button type="submit" class="ud-submit" name="remove_item" value="<?php echo (int)$row['cart_id']; ?>">Remove</button>
                </div>
            </div>
            <?php } ?>
            <div class="ud-total-line">Subtotal · ₹<?php echo number_format($total); ?></div>
            <div class="ud-cart-actions">
                <button type="submit" name="update_cart" value="1" class="ud-submit">Update bag</button>
                <a class="ud-submit" href="index.php#shop" style="text-decoration:none;">Shop more</a>
                <a class="ud-checkout" href="checkout.php">Checkout · ₹<?php echo number_format($total); ?></a>
            </div>
        <?php } ?>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
