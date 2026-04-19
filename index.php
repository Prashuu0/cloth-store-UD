<?php
require_once __DIR__ . '/includes/init.php';

if (isset($_GET['add_cart'])) {
    $product_id = (int) $_GET['add_cart'];
    if ($product_id <= 0) {
        header('Location: index.php');
        exit;
    }
    $exists = $conn->query("SELECT id, stock_quantity FROM products WHERE id = $product_id LIMIT 1");
    if (!$exists || $exists->num_rows === 0) {
        header('Location: index.php');
        exit;
    }
    $productRow = $exists->fetch_assoc();
    $stock = (int)($productRow['stock_quantity'] ?? 0);
    if ($stock <= 0) {
        header('Location: index.php?shop=1');
        exit;
    }
    if ($ud_user_id) {
        $check = $conn->query("SELECT id, quantity FROM cart WHERE user_id = $ud_user_id AND product_id = $product_id LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $existing = $check->fetch_assoc();
            $newQty = min(((int)$existing['quantity']) + 1, $stock);
            $conn->query("UPDATE cart SET quantity = $newQty WHERE user_id = $ud_user_id AND product_id = $product_id");
        } else {
            $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($ud_user_id, $product_id, 1)");
        }
        $ud_cart_count = ud_cart_count($conn, $ud_user_id);
        header('Location: index.php?shop=1');
        exit;
    }
    header('Location: login.php');
    exit;
}

if (isset($_GET['add_wishlist'])) {
    $product_id = (int) $_GET['add_wishlist'];
    if ($product_id <= 0) {
        header('Location: index.php');
        exit;
    }
    $exists = $conn->query("SELECT id FROM products WHERE id = $product_id LIMIT 1");
    if (!$exists || $exists->num_rows === 0) {
        header('Location: index.php');
        exit;
    }
    if ($ud_user_id) {
        $check = $conn->query("SELECT id FROM wishlist WHERE user_id = $ud_user_id AND product_id = $product_id LIMIT 1");
        if ($check && $check->num_rows === 0) {
            $conn->query("INSERT INTO wishlist (user_id, product_id) VALUES ($ud_user_id, $product_id)");
        }
        header('Location: index.php?shop=1');
        exit;
    }
    header('Location: login.php');
    exit;
}

$products_res = $conn->query('
    SELECT p.id, p.name, p.price, p.image, p.stock_quantity, s.shop_name
    FROM products p
    LEFT JOIN shops s ON p.shop_id = s.id
    ORDER BY p.id ASC
');
$products = [];
if ($products_res) {
    while ($row = $products_res->fetch_assoc()) {
        $products[] = $row;
    }
}

$page_title = 'Urban Drip · Streetwear & Essentials';
require_once __DIR__ . '/includes/header.php';
?>

<section class="ud-hero" aria-label="Featured">
    <div class="ud-hero-slides">
        <img src="images/slide1.jpeg" alt="" class="is-active">
        <img src="images/slide2.jpeg" alt="">
        <img src="images/slide3.jpeg" alt="">
    </div>
    <div class="ud-hero-inner">
        <h1>Built for the city.</h1>
        <p>Essential fits, sharp silhouettes, and fabric that lasts — shop the latest drop before it is gone.</p>
        <div class="ud-hero-ctas">
            <a class="ud-cta ud-cta--primary" href="#shop"><i class="fa-solid fa-arrow-down"></i> Browse catalog</a>
            <a class="ud-cta ud-cta--ghost" href="cart.php">View bag</a>
        </div>
    </div>
</section>

<section id="shop" class="ud-section">
    <div class="ud-section-head">
        <h2>Shop all</h2>
        <p><?php echo count($products); ?> styles in stock · Prices include taxes · Images from your catalog</p>
    </div>
    <?php if (count($products) === 0) { ?>
        <p class="ud-muted">No products in the database. Run the SQL files in the database folder to load the catalog.</p>
    <?php } else { ?>
    <div class="ud-grid">
        <?php foreach ($products as $p) {
            $pid = (int) $p['id'];
            $name = htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8');
            $imgUrl = htmlspecialchars(ud_image_url($p['image'] ?? ''), ENT_QUOTES, 'UTF-8');
            $shopName = htmlspecialchars($p['shop_name'] ?: 'UrbanDrip Official', ENT_QUOTES, 'UTF-8');
            $price = (int) $p['price'];
            $stock = max(0, (int)($p['stock_quantity'] ?? 0));
            ?>
        <article class="ud-card">
            <div class="ud-card-img">
                <img src="<?php echo $imgUrl; ?>" alt="<?php echo $name; ?>" loading="lazy" width="400" height="500">
            </div>
            <div class="ud-card-body">
                <h3><?php echo $name; ?></h3>
                <div class="ud-muted" style="font-size:0.8rem;">Shop: <?php echo $shopName; ?></div>
                <div class="ud-muted" style="font-size:0.8rem;">Available: <?php echo $stock; ?></div>
                <div class="ud-price">₹<?php echo number_format($price); ?></div>
                <div class="ud-card-actions">
                    <?php if ($stock > 0) { ?>
                    <a class="ud-atc" href="?add_cart=<?php echo $pid; ?>"><i class="fa-solid fa-bag-shopping"></i> Add to bag</a>
                    <?php } else { ?>
                    <a class="ud-atc" href="#" style="pointer-events:none;opacity:0.6;">Out of stock</a>
                    <?php } ?>
                    <a class="ud-wl" href="?add_wishlist=<?php echo $pid; ?>"><i class="fa-regular fa-heart"></i> Save</a>
                </div>
            </div>
        </article>
        <?php } ?>
    </div>
    <?php } ?>
</section>

<script>
(function(){
  var imgs = document.querySelectorAll('.ud-hero-slides img');
  if (!imgs.length) return;
  var i = 0;
  setInterval(function(){
    imgs[i].classList.remove('is-active');
    i = (i + 1) % imgs.length;
    imgs[i].classList.add('is-active');
  }, 4500);
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
