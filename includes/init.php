<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/db.php';

$ud_user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$ud_role = $_SESSION['role'] ?? 'guest';

function ud_bootstrap_schema(mysqli $conn): void
{
    $conn->query("
        CREATE TABLE IF NOT EXISTS shops (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            owner_id INT(11) NOT NULL,
            shop_name VARCHAR(150) NOT NULL,
            shop_description TEXT DEFAULT NULL,
            shop_address TEXT DEFAULT NULL,
            shop_phone VARCHAR(20) DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX (owner_id),
            CONSTRAINT shops_owner_fk FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");
    $shopCol = $conn->query("SHOW COLUMNS FROM products LIKE 'shop_id'");
    if (!$shopCol || $shopCol->num_rows === 0) {
        $conn->query("ALTER TABLE products ADD COLUMN shop_id INT(11) DEFAULT NULL");
    }
    $adminCol = $conn->query("SHOW COLUMNS FROM products LIKE 'added_by_admin_id'");
    if (!$adminCol || $adminCol->num_rows === 0) {
        $conn->query("ALTER TABLE products ADD COLUMN added_by_admin_id INT(11) DEFAULT NULL");
    }
    $updatedCol = $conn->query("SHOW COLUMNS FROM products LIKE 'updated_at'");
    if (!$updatedCol || $updatedCol->num_rows === 0) {
        $conn->query("ALTER TABLE products ADD COLUMN updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP");
    }
    $stockCol = $conn->query("SHOW COLUMNS FROM products LIKE 'stock_quantity'");
    if (!$stockCol || $stockCol->num_rows === 0) {
        $conn->query("ALTER TABLE products ADD COLUMN stock_quantity INT(11) NOT NULL DEFAULT 0");
    }
    $conn->query("INSERT INTO shops (id, owner_id, shop_name, shop_description, shop_address, shop_phone) VALUES (1, 4, 'UrbanDrip Official', 'Main catalog shop', 'Online', 'N/A') ON DUPLICATE KEY UPDATE shop_name = VALUES(shop_name)");
    $conn->query("UPDATE products SET shop_id = 1 WHERE shop_id IS NULL");
    $conn->query("UPDATE products SET stock_quantity = 50 WHERE stock_quantity IS NULL OR stock_quantity <= 0");
}

function ud_image_url(string $imageName): string
{
    $file = trim($imageName);
    if ($file !== '' && file_exists(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $file)) {
        return 'images/' . rawurlencode($file);
    }
    return 'https://via.placeholder.com/600x750?text=Urban+Drip';
}

function ud_cart_count(mysqli $conn, int $user_id): int
{
    if ($user_id <= 0) {
        return 0;
    }
    $st = $conn->prepare('SELECT COALESCE(SUM(quantity), 0) AS c FROM cart WHERE user_id = ?');
    if (!$st) {
        return 0;
    }
    $st->bind_param('i', $user_id);
    $st->execute();
    $res = $st->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $st->close();
    return $row ? (int) $row['c'] : 0;
}

ud_bootstrap_schema($conn);
$ud_cart_count = ud_cart_count($conn, $ud_user_id);
