USE urbandrip;

INSERT INTO products (id, name, price, image) VALUES
(6, 'Oversized Tee — Charcoal', 649, 'a.jpeg'),
(7, 'Slim Fit Denim', 1199, 'd.jpeg'),
(8, 'Street Hoodie', 1599, 'hoody.jpeg'),
(9, 'Sneaker Crew Socks (3-pack)', 399, 'b.jpeg'),
(10, 'Cargo Joggers', 1299, 'k.jpeg'),
(11, 'Classic White Tee', 599, 'white.jpeg'),
(12, 'Signal Red Tee', 699, 'red.jpeg'),
(13, 'Pattern Shirt', 899, 'crazy.jpeg'),
(14, 'Urban Trouser — Black', 1099, 'j.jpeg'),
(15, 'Layered Jacket', 2499, 'e.jpeg')
ON DUPLICATE KEY UPDATE name = VALUES(name), price = VALUES(price), image = VALUES(image);
