<?php
require_once __DIR__ . '/includes/init.php';

if ($ud_user_id <= 0) {
    header('Location: login.php');
    exit;
}

$orderId = (int)($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    header('Location: orders.php');
    exit;
}

$orderSql = "
    SELECT id, total, payment_method, status, name, address, phone, order_date
    FROM orders
    WHERE id = $orderId AND user_id = $ud_user_id
    LIMIT 1
";
$orderRes = $conn->query($orderSql);
$order = $orderRes ? $orderRes->fetch_assoc() : null;
if (!$order) {
    header('Location: orders.php');
    exit;
}

$itemsRes = $conn->query("
    SELECT p.name, p.image, oi.quantity, p.price
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = $orderId
");

$status = strtolower(trim((string)$order['status']));
$steps = ['Order Placed', 'Confirmed', 'Shipped', 'Out for Delivery', 'Delivered'];
$currentStep = 1;
if (in_array($status, ['confirmed'], true)) {
    $currentStep = 2;
} elseif (in_array($status, ['shipped'], true)) {
    $currentStep = 3;
} elseif (in_array($status, ['out for delivery', 'out_for_delivery'], true)) {
    $currentStep = 4;
} elseif (in_array($status, ['delivered', 'completed'], true)) {
    $currentStep = 5;
}

$page_title = 'Order placed · Urban Drip';
require_once __DIR__ . '/includes/header.php';
?>

<section class="ud-section">
    <div class="ud-order-wrap">
        <div class="ud-order-head">
            <div>
                <h1 class="ud-page-title">Order placed successfully</h1>
                <p class="ud-muted">Order #<?php echo (int)$order['id']; ?> · <?php echo date('d M Y, h:i A', strtotime((string)$order['order_date'])); ?></p>
            </div>
            <a class="ud-submit" href="index.php#shop" style="text-decoration:none;">Continue shopping</a>
        </div>

        <div class="ud-timeline">
            <?php foreach ($steps as $idx => $label) {
                $stepNo = $idx + 1;
                $cls = 'pending';
                if ($stepNo < $currentStep) {
                    $cls = 'done';
                } elseif ($stepNo === $currentStep) {
                    $cls = 'active';
                }
            ?>
            <div class="ud-step <?php echo $cls; ?>">
                <div class="ud-step-dot"><?php echo $stepNo; ?></div>
                <div class="ud-step-label"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <?php } ?>
        </div>

        <div class="ud-order-grid">
            <div class="ud-panel">
                <h3 style="margin-top:0;">Order Summary</h3>
                <?php if ($itemsRes && $itemsRes->num_rows > 0) { while ($item = $itemsRes->fetch_assoc()) { ?>
                <div class="ud-order-item">
                    <img src="<?php echo htmlspecialchars(ud_image_url((string)$item['image']), ENT_QUOTES, 'UTF-8'); ?>" alt="">
                    <div>
                        <strong><?php echo htmlspecialchars((string)$item['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <div class="ud-muted">Qty: <?php echo (int)$item['quantity']; ?> · ₹<?php echo number_format((int)$item['price']); ?></div>
                    </div>
                </div>
                <?php } } ?>
            </div>

            <div class="ud-panel">
                <h3 style="margin-top:0;">Delivery & Payment</h3>
                <p class="ud-muted"><strong>Name:</strong> <?php echo htmlspecialchars((string)$order['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="ud-muted"><strong>Address:</strong> <?php echo nl2br(htmlspecialchars((string)$order['address'], ENT_QUOTES, 'UTF-8')); ?></p>
                <p class="ud-muted"><strong>Phone:</strong> <?php echo htmlspecialchars((string)$order['phone'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="ud-muted"><strong>Payment:</strong> <?php echo strtoupper(htmlspecialchars((string)$order['payment_method'], ENT_QUOTES, 'UTF-8')); ?></p>
                <p class="ud-muted"><strong>Status:</strong> <?php echo htmlspecialchars((string)$order['status'], ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="ud-order-total">Total Paid: ₹<?php echo number_format((int)$order['total']); ?></div>
                <div style="margin-top:1rem;">
                    <a class="ud-checkout" href="orders.php" style="text-decoration:none;">View all orders</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
