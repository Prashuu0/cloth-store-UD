<?php
require_once __DIR__ . '/includes/init.php';
if ($ud_user_id <= 0) {
    header('Location: login.php');
    exit;
}
if (isset($_GET['remove'])) {
    $removeId = (int)($_GET['remove'] ?? 0);
    if ($removeId > 0) {
        $conn->query("DELETE FROM wishlist WHERE user_id = $ud_user_id AND product_id = $removeId");
    }
    header('Location: wishlist.php');
    exit;
}

$page_title = 'Wishlist · Urban Drip';
require_once __DIR__ . '/includes/header.php';

$result = $conn->query("
    SELECT products.id AS product_id, products.name, products.price, products.image
    FROM wishlist
    JOIN products ON wishlist.product_id = products.id
    WHERE wishlist.user_id = " . $ud_user_id . "
    ORDER BY wishlist.id DESC
");
?>

<section class="ud-section">
    <h1 class="ud-page-title">Wishlist</h1>
    <p class="ud-muted">Saved pieces — move them to your bag anytime.</p>

    <?php if (!$result || $result->num_rows === 0) { ?>
        <p class="ud-muted" style="margin-top:1rem;">Nothing saved yet. <a href="index.php#shop">Browse the shop</a>.</p>
    <?php } else { ?>
    <div class="ud-grid" style="margin-top:1.25rem;">
        <?php while ($row = $result->fetch_assoc()) {
            $pid = (int) $row['product_id'];
            $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
            $imgUrl = htmlspecialchars(ud_image_url($row['image'] ?? ''), ENT_QUOTES, 'UTF-8');
            ?>
        <article class="ud-card">
            <div class="ud-card-img">
                <img src="<?php echo $imgUrl; ?>" alt="<?php echo $name; ?>" loading="lazy" width="400" height="500">
            </div>
            <div class="ud-card-body">
                <h3><?php echo $name; ?></h3>
                <div class="ud-price">₹<?php echo number_format((int) $row['price']); ?></div>
                <div class="ud-card-actions">
                    <a class="ud-atc" href="add_to_cart.php?id=<?php echo $pid; ?>">Add to bag</a>
                    <a class="ud-wl" href="wishlist.php?remove=<?php echo $pid; ?>">Remove</a>
                </div>
            </div>
        </article>
        <?php } ?>
    </div>
    <div style="margin-top:1rem;">
        <a class="ud-submit" style="text-decoration:none;" href="index.php#shop">Shop more</a>
    </div>
    <?php } ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
