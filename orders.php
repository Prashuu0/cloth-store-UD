<?php
require_once __DIR__ . '/includes/init.php';

$page_title = 'Orders · Urban Drip';
require_once __DIR__ . '/includes/header.php';

$uid = (int) $ud_user_id;
if ($uid <= 0) {
    echo '<section class="ud-section"><p class="ud-muted">Please <a href="login.php">sign in</a> to view orders.</p></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$sql = "
    SELECT o.id AS order_id, o.total, o.payment_method, o.status,
           GROUP_CONCAT(p.name ORDER BY oi.id SEPARATOR ', ') AS products
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.user_id = $uid
    GROUP BY o.id
    ORDER BY o.id DESC
";
$result = $conn->query($sql);
?>

<section class="ud-section">
    <h1 class="ud-page-title">Your orders</h1>
    <p class="ud-muted">Only your account — nothing from other shoppers.</p>

    <div class="ud-table-wrap" style="margin-top:1.25rem;">
        <table class="ud-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Track</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>#' . (int) $row['order_id'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['products'], ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>₹' . number_format((int) $row['total']) . '</td>';
                    echo '<td>' . strtoupper(htmlspecialchars($row['payment_method'], ENT_QUOTES, 'UTF-8')) . '</td>';
                    echo '<td><span class="ud-status">' . htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') . '</span></td>';
                    echo '<td><a class="ud-submit" style="text-decoration:none;" href="order_success.php?order_id=' . (int)$row['order_id'] . '">Track</a></td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" class="ud-muted">No orders yet. <a href="index.php#shop">Start shopping</a>.</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
