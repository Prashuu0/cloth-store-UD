<?php
if (!isset($page_title)) {
    $page_title = 'Urban Drip';
}
if (!isset($ud_cart_count)) {
    $ud_cart_count = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/store.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?php if (!empty($extra_head)) {
    echo $extra_head;
} ?>
</head>
<body>
<div class="ud-announce">Free delivery on orders over ₹999 · Easy returns · COD available</div>
<header class="ud-header">
    <a class="ud-brand" href="index.php">
        <span class="ud-brand-mark">UD</span>
        <span class="ud-brand-text">Urban Drip</span>
    </a>
    <nav class="ud-menu" aria-label="Main">
        <a href="index.php">Shop</a>
        <a href="index.php#shop">All products</a>
        <a href="wishlist.php">Wishlist</a>
        <a href="orders.php">Orders</a>
        <a href="contact.php">Contact</a>
        <a href="admin_portal.php">Admin Panel</a>
    </nav>
    <div class="ud-actions">
        <?php if (isset($_SESSION['user_name'])) { ?>
        <span class="ud-user"><?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php if (($_SESSION['role'] ?? '') === 'admin') { ?>
        <a class="ud-btn ud-btn-ghost" href="admin_portal.php">My shop</a>
        <?php } ?>
        <a class="ud-btn ud-btn-ghost" href="logout.php">Logout</a>
        <?php } else { ?>
        <a class="ud-btn ud-btn-ghost" href="login.php">Sign in</a>
        <a class="ud-btn ud-btn-primary" href="register.php">Join</a>
        <a class="ud-btn ud-btn-ghost" href="admin_login.php">Admin login</a>
        <?php } ?>
        <a class="ud-bag" href="cart.php" title="Shopping bag">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            <?php if ($ud_cart_count > 0) { ?>
            <span class="ud-bag-count"><?php echo (int) $ud_cart_count; ?></span>
            <?php } ?>
        </a>
        <button type="button" class="ud-theme" id="themeToggle" aria-label="Toggle light mode"></button>
    </div>
</header>
<main class="ud-main">
