-- OPTIONAL starter menu for a demo site. Import after init.sql.
-- The prices below are placeholders: edit them, or skip this file and add your own products
-- in the admin panel (or export your real products from phpMyAdmin instead).
-- Images must exist in the uploaded_img folder.
INSERT INTO `products` (`name`, `category`, `price`, `image`) VALUES
('Margherita', 'Veg', 8, 'margherita.jpg'),
('Quattro Formaggi', 'Veg', 10, 'quattro formaggi.jpg'),
('Funghi', 'Veg', 9, 'funghi.jpg'),
('Primavera', 'Veg', 10, 'primavera.jpg'),
('Pepperoni', 'Non-Veg', 11, 'pepperoni.jpg'),
('Prosciutto e Funghi', 'Non-Veg', 11, 'prosciutto e funghi.jpg'),
('Carbonara', 'Non-Veg', 12, 'carbonara.jpg'),
('Tonno e Cipolla', 'Non-Veg', 11, 'tonno-cipolla.jpg'),
('Quattro Stagioni', 'Non-Veg', 12, 'quattro stagioni.jpg'),
('Capricciosa', 'Non-Veg', 12, 'capricciosa.jpg'),
('Coca Cola', 'Drinks', 3, 'coca cola.jpg'),
('Water', 'Drinks', 2, 'water.jpg'),
('Lipton', 'Drinks', 3, 'lipton.jpg'),
('Beer', 'Drinks', 4, 'beer.jpg');
