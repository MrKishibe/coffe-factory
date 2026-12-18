-- Coffee factory — Base de datos limpia con nombres de tablas en inglés
-- Importar en MySQL / phpMyAdmin:
--   mysql -u root < config/coffe_factory.sql

CREATE DATABASE IF NOT EXISTS `coffe_factory`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `coffe_factory`;

DROP TABLE IF EXISTS `product_variants`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `exchange_rates`;

-- Tablas antiguas en español si existieran
DROP TABLE IF EXISTS `producto_variante`;
DROP TABLE IF EXISTS `producto`;
DROP TABLE IF EXISTS `categoria`;
DROP TABLE IF EXISTS `usuario`;
DROP TABLE IF EXISTS `tasa_cambio`;

CREATE TABLE `categories` (
  `id` VARCHAR(60) NOT NULL,
  `title` VARCHAR(120) NOT NULL,
  `position` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(160) NOT NULL,
  `category_id` VARCHAR(60) NOT NULL,
  `name` VARCHAR(160) NOT NULL,
  `name_cn` VARCHAR(160) NULL,
  `description` TEXT NULL,
  `price` DECIMAL(10,2) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `position` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_variants` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `label` VARCHAR(120) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `position` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_variants_product` (`product_id`),
  CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `role` ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `exchange_rates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rate` DECIMAL(12,2) NOT NULL,
  `source` VARCHAR(190) NOT NULL,
  `fetched_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categorías
INSERT INTO `categories` (`id`, `title`, `position`) VALUES
('cafe-caliente', 'Café', 0),
('cafe-frio', 'Café Frío', 1),
('infusiones', 'Infusiones', 2),
('bebidas-frias', 'Bebidas Frías', 3),
('bubble-tea', 'Bubble Tea', 4),
('desayunos', 'Desayunos', 5),
('entradas', 'Entradas', 6),
('comida-china', 'Comida China', 7);

-- Productos
INSERT INTO `products` (`id`, `slug`, `category_id`, `name`, `name_cn`, `description`, `price`, `is_active`, `position`) VALUES
-- Café
(1, 'ristretto', 'cafe-caliente', 'Ristretto', NULL, NULL, 2.00, 1, 0),
(2, 'espresso', 'cafe-caliente', 'Espresso', NULL, NULL, 2.00, 1, 1),
(3, 'lungo', 'cafe-caliente', 'Lungo', NULL, NULL, 2.00, 1, 2),
(4, 'guayoyo', 'cafe-caliente', 'Guayoyo', NULL, NULL, 1.50, 1, 3),
(5, 'americano', 'cafe-caliente', 'Americano', NULL, NULL, 2.00, 1, 4),
(6, 'macchiato', 'cafe-caliente', 'Macchiato', NULL, NULL, 2.50, 1, 5),
(7, 'latte', 'cafe-caliente', 'Latte', NULL, NULL, 3.00, 1, 6),
(8, 'latte-vainilla', 'cafe-caliente', 'Latte vainilla', NULL, NULL, 3.50, 1, 7),
(9, 'latte-macchiato', 'cafe-caliente', 'Latte Macchiato', NULL, NULL, 3.00, 1, 8),
(10, 'capuccino', 'cafe-caliente', 'Capuccino', NULL, NULL, 3.00, 1, 9),
(11, 'mocaccino', 'cafe-caliente', 'Mocaccino', NULL, NULL, 3.50, 1, 10),
(12, 'bombon', 'cafe-caliente', 'Bombon', NULL, NULL, 5.00, 1, 11),
(13, 'toddy', 'cafe-caliente', 'Toddy', NULL, NULL, 4.00, 1, 12),

-- Café Frío
(14, 'parchita-coffee', 'cafe-frio', 'Parchita coffee', NULL, NULL, 4.00, 1, 0),
(15, 'orange-coffee', 'cafe-frio', 'Orange coffee', NULL, NULL, 4.00, 1, 1),
(16, 'aerocano', 'cafe-frio', 'Aerocano', NULL, NULL, 4.00, 1, 2),
(17, 'latte-vainilla-frio', 'cafe-frio', 'Latte vainilla frío', NULL, NULL, 5.00, 1, 3),
(18, 'frapumoca', 'cafe-frio', 'Frapumoca', NULL, NULL, 4.00, 1, 4),
(19, 'caramel-macchiato-frio', 'cafe-frio', 'Caramel Macchiato frío', NULL, NULL, 5.00, 1, 5),
(20, 'frapucchino', 'cafe-frio', 'Frapucchino', NULL, NULL, 7.00, 1, 6),
(21, 'frapucchino-de-samba', 'cafe-frio', 'Frapucchino de Samba', NULL, NULL, 8.00, 1, 7),
(22, 'frapucchino-de-oreo', 'cafe-frio', 'Frapucchino de Oreo', NULL, NULL, 8.00, 1, 8),
(23, 'toddy-frio', 'cafe-frio', 'Toddy frío', NULL, NULL, 6.50, 1, 9),

-- Infusiones
(24, 'manzanilla', 'infusiones', 'Manzanilla', NULL, NULL, 1.50, 1, 0),
(25, 'frutos-rojos', 'infusiones', 'Frutos Rojos', NULL, NULL, 1.50, 1, 1),
(26, 'te-verde', 'infusiones', 'Té verde', NULL, NULL, 1.50, 1, 2),
(27, 'te-negro', 'infusiones', 'Té Negro', NULL, NULL, 1.50, 1, 3),

-- Bebidas Frías
(28, 'jugo-de-parchita-batido', 'bebidas-frias', 'Jugo de parchita (Batido)', NULL, NULL, 5.00, 1, 0),
(29, 'jugo-de-melon-batido', 'bebidas-frias', 'Jugo de melón (Batido)', NULL, NULL, 5.00, 1, 1),
(30, 'jugo-de-fresa-batido', 'bebidas-frias', 'Jugo de fresa (Batido)', NULL, NULL, 5.00, 1, 2),
(31, 'jugo-de-patilla-batido', 'bebidas-frias', 'Jugo de patilla (Batido)', NULL, NULL, 5.00, 1, 3),
(32, 'jugo-de-lechosa-batido', 'bebidas-frias', 'Jugo de lechosa (Batido)', NULL, NULL, 5.00, 1, 4),
(33, 'jugo-de-pina-batido', 'bebidas-frias', 'Jugo de piña (Batido)', NULL, NULL, 5.00, 1, 5),
(34, 'limonada', 'bebidas-frias', 'Limonada', NULL, NULL, 6.00, 1, 6),
(35, 'merengada-de-pina', 'bebidas-frias', 'Merengada de piña', NULL, NULL, 7.00, 1, 7),
(36, 'merengada-de-fresa', 'bebidas-frias', 'Merengada de fresa', NULL, NULL, 7.00, 1, 8),
(37, 'merengada-de-melon', 'bebidas-frias', 'Merengada de melón', NULL, NULL, 7.00, 1, 9),
(38, 'merengada-de-lechosa', 'bebidas-frias', 'Merengada de lechosa', NULL, NULL, 7.00, 1, 10),
(39, 'merengada-de-samba', 'bebidas-frias', 'Merengada de Samba', NULL, NULL, 8.00, 1, 11),
(40, 'merengada-de-oreo', 'bebidas-frias', 'Merengada de Oreo', NULL, NULL, 8.00, 1, 12),

-- Bubble Tea
(41, 'bubble-tea', 'bubble-tea', 'Bubble tea', '珍珠奶茶', NULL, 6.00, 1, 0),
(42, 'bubble-tea-de-te-verde', 'bubble-tea', 'Bubble tea de té verde', '柠檬清茶', NULL, 6.00, 1, 1),
(43, 'boya-tea', 'bubble-tea', 'Boya tea', '伯牙绝弦', NULL, 6.00, 1, 2),
(44, 'guihua-tea', 'bubble-tea', 'Guihua tea', '桂馥兰香', NULL, 6.00, 1, 3),
(45, 'fusion-tea', 'bubble-tea', 'Fusion tea', '烧仙草奶茶', NULL, 7.00, 1, 4),
(46, 'super-fruta-tea', 'bubble-tea', 'Super fruta tea', '超级水果茶', NULL, 7.00, 1, 5),
(47, 'matcha', 'bubble-tea', 'Matcha', '抹茶奶茶', NULL, 7.00, 1, 6),
(48, 'fresa-tea-con-coco', 'bubble-tea', 'Fresa tea con coco', '草莓椰椰', NULL, 7.00, 1, 7),
(49, 'mango-tea-con-coco', 'bubble-tea', 'Mango tea con coco', '芒果椰椰', NULL, 7.00, 1, 8),
(50, 'yogurt-tea-con-fresa', 'bubble-tea', 'Yogurt tea con fresa', '草莓益生菌', NULL, 7.00, 1, 9),
(51, 'yogurt-tea-con-parchita', 'bubble-tea', 'Yogurt tea con parchita', '百香果益生菌', NULL, 7.00, 1, 10),
(52, 'uva-tea', 'bubble-tea', 'Uva tea', '多肉葡萄', NULL, 7.00, 1, 11),
(53, 'naranja-tea', 'bubble-tea', 'Naranja tea', '满杯香橙', NULL, 7.00, 1, 12),
(54, 'lemon-tea', 'bubble-tea', 'Lemon tea', '柠檬茶', NULL, 4.50, 1, 13),
(55, 'lemon-tea-con-parchita', 'bubble-tea', 'Lemon tea con parchita', '百香柠檬茶', NULL, 5.00, 1, 14),

-- Desayunos
(56, 'arepas', 'desayunos', 'Arepas', NULL, NULL, NULL, 1, 0),
(57, 'sandwich-deli', 'desayunos', 'Sandwich Deli', NULL, NULL, NULL, 1, 1),
(58, 'empanada', 'desayunos', 'Empanada', NULL, NULL, NULL, 1, 2),

-- Entradas
(59, 'ensalada-cesar', 'entradas', 'Ensalada César', NULL, NULL, NULL, 1, 0),
(60, 'tequenos', 'entradas', 'Tequeños', NULL, NULL, 5.00, 1, 1),
(61, 'tortilla', 'entradas', 'Tortilla', NULL, NULL, 5.00, 1, 2),
(62, 'club-house', 'entradas', 'Club house', NULL, NULL, 9.00, 1, 3),
(63, 'hamburguesa-crispi', 'entradas', 'Hamburguesa Crispi', NULL, NULL, 8.00, 1, 4),
(64, 'hamburguesa-coffee-factory', 'entradas', 'Hamburguesa Coffee Factory', NULL, 'Lleva pan de molde de mantequilla con carne de 200gm, tocineta, queso amarillo, jamón y cebolla caramelizada.', 10.00, 1, 5),
(65, 'hamburguesa-clasica', 'entradas', 'Hamburguesa clásica', NULL, NULL, 7.00, 1, 6),
(66, 'papas-fritas', 'entradas', 'Papas fritas', NULL, NULL, 5.00, 1, 7),
(67, 'nuggets', 'entradas', 'Nuggets', NULL, NULL, 12.00, 1, 8),

-- Comida China
(68, 'croquetas-de-pulpo', 'comida-china', 'Croquetas de pulpo', NULL, NULL, 14.00, 1, 0),
(69, 'enrollado-de-pollo', 'comida-china', 'Enrollado de pollo', NULL, NULL, 8.00, 1, 1),
(70, 'cajita-crocante', 'comida-china', 'Cajita crocante', NULL, NULL, 9.50, 1, 2),
(71, 'cajita-mixta', 'comida-china', 'Cajita mixta', NULL, NULL, 9.50, 1, 3),
(72, 'cajita-de-batata', 'comida-china', 'Cajita de batata', NULL, NULL, 5.00, 1, 4),
(73, 'croquetas-curri', 'comida-china', 'Croquetas curri', NULL, NULL, 8.00, 1, 5),
(74, 'maiz-de-guangdong', 'comida-china', 'Maíz de guangdong', NULL, NULL, 8.00, 1, 6),
(75, 'liangban', 'comida-china', 'Liangban', NULL, NULL, 9.50, 1, 7),
(76, 'liangban-de-pollo', 'comida-china', 'Liangban de pollo', NULL, NULL, 8.50, 1, 8),
(77, 'sopa-wonton', 'comida-china', 'Sopa wonton', NULL, NULL, 8.00, 1, 9),
(78, 'sopa-wonton-de-pescado', 'comida-china', 'Sopa wonton de pescado', NULL, 'Wonton de pescado, masa de pescado rellena de cerdo y sopa de vegetales.', 12.00, 1, 10),
(79, 'sopa-de-pasta-con-carne', 'comida-china', 'Sopa de pasta con carne', NULL, 'Pasta de salsa blanca de res guisada y sopa con lechuga.', 10.00, 1, 11),
(80, 'sopa-de-pasta', 'comida-china', 'Sopa de pasta', NULL, 'Pasta blanca gruesa con carne de cerdo y sopa de vegetales.', 10.00, 1, 12),
(81, 'sopa-de-pasta-con-pato', 'comida-china', 'Sopa de pasta con pato', NULL, NULL, 12.00, 1, 13),
(82, 'sopa-picante', 'comida-china', 'Sopa picante', NULL, 'Sopa de res al curry.', 12.00, 1, 14),
(83, 'sopa-de-pasta-picante', 'comida-china', 'Sopa de pasta picante', NULL, 'Bowl de fideos picantes con cerdo, vegetales y huevo frito.', 12.00, 1, 15),
(84, 'pasta-con-salsa-xo', 'comida-china', 'Pasta con salsa xo', NULL, NULL, 9.50, 1, 16),
(85, 'ravioli-relleno-de-carne-cerdo', 'comida-china', 'Ravioli relleno de carne/cerdo', NULL, 'Raviolis rellenos de carne de cerdo y cebollín.', NULL, 1, 17),
(86, 'raviolis-de-maiz', 'comida-china', 'Raviolis de maíz', NULL, 'Dumplings rellenos de carne de cerdo con maíz y zanahoria.', 8.00, 1, 18),
(87, 'pasta-salteada', 'comida-china', 'Pasta salteada', NULL, 'Fideos de arroz salteados con carne de res.', 10.00, 1, 19),
(88, 'arroz-chino', 'comida-china', 'Arroz chino', NULL, NULL, 5.00, 1, 20),
(89, 'pollo-broster', 'comida-china', 'Pollo broster', NULL, NULL, NULL, 1, 21),
(90, 'cotufa-de-pollo', 'comida-china', 'Cotufa de pollo', NULL, NULL, 7.00, 1, 22);

-- Variantes
INSERT INTO `product_variants` (`id`, `product_id`, `label`, `price`, `position`) VALUES
(1, 56, 'Carne Mechada', 3.50, 0),
(2, 56, 'Pollo', 3.50, 1),
(3, 56, 'Jamón y queso', 3.00, 2),
(4, 57, 'Con huevo', 4.00, 0),
(5, 57, 'Con pollo', 5.00, 1),
(6, 58, 'Carne mechada', 3.00, 0),
(7, 58, 'Pollo', 3.00, 1),
(8, 58, 'Jamón y queso', 2.50, 2),
(9, 59, 'Clásica', 8.00, 0),
(10, 59, 'Con pollo', 9.50, 1),
(11, 85, 'Pequeño (P)', 8.00, 0),
(12, 85, 'Grande (G)', 10.00, 1),
(13, 89, '8 piezas', 10.00, 0),
(14, 89, '12 piezas', 13.00, 1);

-- Usuarios por defecto (Contraseñas: admin123 y cliente123)
INSERT INTO `users` (`id`, `email`, `password_hash`, `name`, `role`) VALUES
(1, 'admin@coffe_factory.local', '$2y$10$9aReGt13k9f7AYI3Z.KlxuC.DdOKJUTicGRs.9Uif7yn.BIdrU57.', 'Administrador', 'admin'),
(2, 'cliente@coffe_factory.local', '$2y$10$VVygwP6kmHFnZilbFWYZyOHeg5G3DSYuBgyvCJY2zBI9dHpLngorK', 'Cliente Demo', 'cliente');

-- Tasa inicial de ejemplo (Si la API no responde de inmediato)
INSERT INTO `exchange_rates` (`id`, `rate`, `source`, `fetched_at`) VALUES
(1, 60.00, 'Oficial BCV • Inicial', NOW());
