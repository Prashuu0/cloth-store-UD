# UrbanDrip - Multi-Shop Clothing Store (PHP + MySQL)

UrbanDrip is a full-stack clothing e-commerce project built with core PHP, MySQL, HTML/CSS, and JavaScript.
It supports separate user and admin flows, multi-shop management for admins, cart/wishlist, stock tracking, and order status timeline UI.

## Key Features

- **User flow**
  - Register and login as customer
  - Browse products with modern UI
  - Add/remove products in cart
  - Save/remove products in wishlist
  - Checkout with COD/Online option
  - View order history and order tracking timeline

- **Admin flow**
  - Dedicated admin register/login
  - Create own shop with details
  - Add products to specific shop
  - Add stock quantity while adding product
  - View sold quantity and remaining stock per product

- **Inventory and order logic**
  - Stock validation before order placement
  - Auto stock deduction after successful order
  - Out-of-stock handling on product cards
  - Missing product image fallback support

## Tech Stack

- **Backend:** PHP 8+
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Server:** Apache (XAMPP)

## Project Structure

```text
urbandrip/
|-- admin/
|-- css/
|-- database/
|   |-- urbandrip.sql
|   |-- seed_more_products.sql
|-- images/
|-- includes/
|   |-- init.php
|   |-- header.php
|   |-- footer.php
|-- index.php
|-- cart.php
|-- checkout.php
|-- place_order.php
|-- orders.php
|-- order_success.php
|-- admin_portal.php
|-- admin_login.php
|-- admin_register.php
```

## Setup Instructions (Local with XAMPP)

1. Install XAMPP and start **Apache** + **MySQL**.
2. Put project folder inside:
   - `D:\xampp\htdocs\urbandrip` (or your XAMPP htdocs path)
3. Open phpMyAdmin and create database:
   - `urbandrip`
4. Import:
   - `database/urbandrip.sql`
5. (Optional but recommended) import:
   - `database/seed_more_products.sql`
6. Open browser:
   - `http://localhost/urbandrip`

## Important Notes

- If products show out of stock on fresh setup, run:

```sql
USE urbandrip;
UPDATE products
SET stock_quantity = 50
WHERE stock_quantity IS NULL OR stock_quantity <= 0;
```

- Product image files are loaded from `images/` folder.
- Product image filename is stored in `products.image` column.

## Default Roles

- `users.role = 'user'` for customers
- `users.role = 'admin'` for shop owners/admins

## Future Improvements

- Secure password hashing (`password_hash` / `password_verify`)
- Payment gateway integration
- Admin order-status update panel
- Search, filters, and pagination
- JWT/session hardening and CSRF protection

## Author

**Prashant Kumar**  
GitHub: [Prashuu0](https://github.com/Prashuu0)  
Repository: [cloth-store-UD](https://github.com/Prashuu0/cloth-store-UD)