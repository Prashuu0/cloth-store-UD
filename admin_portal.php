<?php
require_once __DIR__ . '/includes/init.php';
if ($ud_user_id <= 0 || $ud_role !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

$msg = '';
if (isset($_POST['create_shop'])) {
    $shopName = $conn->real_escape_string(trim($_POST['shop_name'] ?? ''));
    $shopDesc = $conn->real_escape_string(trim($_POST['shop_description'] ?? ''));
    $shopAddress = $conn->real_escape_string(trim($_POST['shop_address'] ?? ''));
    $shopPhone = $conn->real_escape_string(trim($_POST['shop_phone'] ?? ''));
    if ($shopName !== '') {
        $conn->query("INSERT INTO shops (owner_id, shop_name, shop_description, shop_address, shop_phone) VALUES ($ud_user_id, '$shopName', '$shopDesc', '$shopAddress', '$shopPhone')");
        $msg = 'Shop created successfully.';
    }
}

if (isset($_POST['add_product'])) {
    $shopId = (int)($_POST['shop_id'] ?? 0);
    $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
    $price = (int)($_POST['price'] ?? 0);
    $image = $conn->real_escape_string(trim($_POST['image'] ?? ''));
    $addQuantity = (int)($_POST['add_quantity'] ?? 0);
    if ($shopId > 0 && $name !== '' && $price > 0 && $addQuantity > 0) {
        $verify = $conn->query("SELECT id FROM shops WHERE id = $shopId AND owner_id = $ud_user_id LIMIT 1");
        if ($verify && $verify->num_rows === 1) {
            $existing = $conn->query("SELECT id FROM products WHERE shop_id = $shopId AND name = '$name' LIMIT 1");
            if ($existing && $existing->num_rows === 1) {
                $existingRow = $existing->fetch_assoc();
                $productId = (int)$existingRow['id'];
                $conn->query("UPDATE products SET price = $price, image = '$image', stock_quantity = stock_quantity + $addQuantity WHERE id = $productId");
                $msg = 'Product stock increased in your shop.';
            } else {
                $conn->query("INSERT INTO products (name, price, image, shop_id, added_by_admin_id, stock_quantity) VALUES ('$name', $price, '$image', $shopId, $ud_user_id, $addQuantity)");
                $msg = 'Product added to your shop.';
            }
        }
    }
}

$myShops = $conn->query("SELECT id, shop_name, shop_description, shop_address, shop_phone, created_at FROM shops WHERE owner_id = $ud_user_id ORDER BY id DESC");
$myProducts = $conn->query("
    SELECT p.id, p.name, p.price, p.image, p.stock_quantity, s.shop_name,
           COALESCE(SUM(oi.quantity), 0) AS sold_quantity
    FROM products p
    JOIN shops s ON s.id = p.shop_id
    LEFT JOIN order_items oi ON oi.product_id = p.id
    WHERE s.owner_id = $ud_user_id
    GROUP BY p.id, p.name, p.price, p.image, p.stock_quantity, s.shop_name
    ORDER BY p.id DESC
");

$page_title = 'Admin Portal · Urban Drip';
require_once __DIR__ . '/includes/header.php';
?>

<section class="ud-section">
    <h1 class="ud-page-title">Admin Portal</h1>
    <p class="ud-muted">Create your shop, fill details, then add products for customers.</p>
    <?php if ($msg !== '') { ?>
    <p class="ud-muted" style="color:#22c55e;"><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1rem;margin-top:1rem;">
        <div class="ud-panel ud-form">
            <h3 style="margin-top:0;">1) Create Shop</h3>
            <form method="post">
                <input type="text" name="shop_name" placeholder="Shop Name" required>
                <textarea name="shop_description" placeholder="Shop Description" rows="3"></textarea>
                <input type="text" name="shop_address" placeholder="Shop Address">
                <input type="text" name="shop_phone" placeholder="Shop Phone">
                <button type="submit" name="create_shop" value="1">Create Shop</button>
            </form>
        </div>

        <div class="ud-panel ud-form">
            <h3 style="margin-top:0;">2) Add Product to Shop</h3>
            <form method="post">
                <select name="shop_id" required style="width:100%;padding:0.65rem 0.85rem;margin-bottom:0.75rem;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);">
                    <option value="">Select Your Shop</option>
                    <?php
                    if ($myShops && $myShops->num_rows > 0) {
                        $myShops->data_seek(0);
                        while ($s = $myShops->fetch_assoc()) {
                            echo '<option value="' . (int)$s['id'] . '">' . htmlspecialchars($s['shop_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                        }
                    }
                    ?>
                </select>
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" name="price" placeholder="Price" min="1" required>
                <input type="number" name="add_quantity" placeholder="How many units adding now?" min="1" required>
                <input type="text" name="image" placeholder="Image filename (e.g. r.jpeg)">
                <button type="submit" name="add_product" value="1">Add Product</button>
            </form>
        </div>
    </div>

    <div class="ud-panel" style="margin-top:1rem;">
        <h3 style="margin-top:0;">Your Shops</h3>
        <?php if (!$myShops || $myShops->num_rows === 0) { ?>
            <p class="ud-muted">No shop yet. Create your first shop above.</p>
        <?php } else { ?>
            <?php $myShops->data_seek(0); while ($shop = $myShops->fetch_assoc()) { ?>
                <div style="padding:0.75rem 0;border-bottom:1px solid var(--border);">
                    <strong><?php echo htmlspecialchars($shop['shop_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <div class="ud-muted"><?php echo htmlspecialchars((string)$shop['shop_description'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="ud-muted"><?php echo htmlspecialchars((string)$shop['shop_address'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string)$shop['shop_phone'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>

    <div class="ud-panel" style="margin-top:1rem;">
        <h3 style="margin-top:0;">Products in Your Shops (Sales + Stock)</h3>
        <div class="ud-table-wrap">
            <table class="ud-table">
                <thead><tr><th>ID</th><th>Product</th><th>Shop</th><th>Price</th><th>Sold</th><th>Remaining</th></tr></thead>
                <tbody>
                    <?php if (!$myProducts || $myProducts->num_rows === 0) { ?>
                        <tr><td colspan="6" class="ud-muted">No products yet.</td></tr>
                    <?php } else { while ($p = $myProducts->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo (int)$p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($p['shop_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>₹<?php echo number_format((int)$p['price']); ?></td>
                            <td><?php echo (int)$p['sold_quantity']; ?></td>
                            <td><?php echo max(0, (int)$p['stock_quantity']); ?></td>
                        </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
