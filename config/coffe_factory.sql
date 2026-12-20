-- Coffee factory — esquema en español
-- Importar en MySQL / phpMyAdmin:
--   mysql -u root < config/coffe_factory.sql
-- También funciona desde phpMyAdmin > Importar.

CREATE DATABASE IF NOT EXISTS `coffe_factory`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `coffe_factory`;

DROP TABLE IF EXISTS `product_variants`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `exchange_rates`;

DROP TABLE IF EXISTS `producto_variante`;
DROP TABLE IF EXISTS `producto`;
DROP TABLE IF EXISTS `categoria`;
DROP TABLE IF EXISTS `usuario`;
DROP TABLE IF EXISTS `tasa_cambio`;

CREATE TABLE `categoria` (
  `idcategoria` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombrecategoria` VARCHAR(120) NOT NULL,
  `estatus` TINYINT(1) NOT NULL DEFAULT 1,
  `posicion` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`idcategoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `producto` (
  `idproducto` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `idcategoria` INT UNSIGNED NOT NULL,
  `nombre` VARCHAR(160) NOT NULL,
  `nombrechino` VARCHAR(160) NULL COMMENT 'Opcional: solo algunos productos',
  `descripcion` TEXT NULL,
  `precio` DECIMAL(10,2) NULL COMMENT 'NULL cuando el producto tiene variantes',
  `estatus` TINYINT(1) NOT NULL DEFAULT 1,
  `posicion` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`idproducto`),
  KEY `idx_producto_categoria` (`idcategoria`),
  CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`idcategoria`)
    REFERENCES `categoria` (`idcategoria`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `producto_variante` (
  `idvariante` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `idproducto` INT UNSIGNED NOT NULL,
  `nombre` VARCHAR(120) NOT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  `estatus` TINYINT(1) NOT NULL DEFAULT 1,
  `posicion` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`idvariante`),
  KEY `idx_variante_producto` (`idproducto`),
  CONSTRAINT `fk_variante_producto` FOREIGN KEY (`idproducto`)
    REFERENCES `producto` (`idproducto`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `usuario` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `correo` VARCHAR(190) NOT NULL,
  `contraseña` VARCHAR(255) NOT NULL,
  `nombre` VARCHAR(120) NULL,
  `estatus` TINYINT(1) NOT NULL DEFAULT 1,
  `ultimo_ingreso` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tasa_cambio` (
  `idtasa` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `valor` DECIMAL(12,2) NOT NULL,
  `fuente` VARCHAR(190) NOT NULL,
  `consultada_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idtasa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categoria` (`idcategoria`, `nombrecategoria`, `estatus`, `posicion`) VALUES
(1, 'Café', 1, 0),
(2, 'Café Frío', 1, 1),
(3, 'Infusiones', 1, 2),
(4, 'Bebidas Frías', 1, 3),
(5, 'Bubble Tea', 1, 4),
(6, 'Desayunos', 1, 5),
(7, 'Entradas', 1, 6),
(8, 'Comida China', 1, 7);

INSERT INTO `producto` (`idproducto`, `idcategoria`, `nombre`, `nombrechino`, `descripcion`, `precio`, `estatus`, `posicion`) VALUES
(1, 1, 'Ristretto', NULL, NULL, 2.00, 1, 0),
(2, 1, 'Espresso', NULL, NULL, 2.00, 1, 1),
(3, 1, 'Lungo', NULL, NULL, 2.00, 1, 2),
(4, 1, 'Guayoyo', NULL, NULL, 1.50, 1, 3),
(5, 1, 'Americano', NULL, NULL, 2.00, 1, 4),
(6, 1, 'Macchiato', NULL, NULL, 2.50, 1, 5),
(7, 1, 'Latte', NULL, NULL, 3.00, 1, 6),
(8, 1, 'Latte vainilla', NULL, NULL, 3.50, 1, 7),
(9, 1, 'Latte Macchiato', NULL, NULL, 3.00, 1, 8),
(10, 1, 'Capuccino', NULL, NULL, 3.00, 1, 9),
(11, 1, 'Mocaccino', NULL, NULL, 3.50, 1, 10),
(12, 1, 'Bombon', NULL, NULL, 5.00, 1, 11),
(13, 1, 'Toddy', NULL, NULL, 4.00, 1, 12),
(14, 2, 'Parchita coffee', NULL, NULL, 4.00, 1, 0),
(15, 2, 'Orange coffee', NULL, NULL, 4.00, 1, 1),
(16, 2, 'Aerocano', NULL, NULL, 4.00, 1, 2),
(17, 2, 'Latte vainilla frío', NULL, NULL, 5.00, 1, 3),
(18, 2, 'Frapumoca', NULL, NULL, 4.00, 1, 4),
(19, 2, 'Caramel Macchiato frío', NULL, NULL, 5.00, 1, 5),
(20, 2, 'Frapucchino', NULL, NULL, 7.00, 1, 6),
(21, 2, 'Frapucchino de Samba', NULL, NULL, 8.00, 1, 7),
(22, 2, 'Frapucchino de Oreo', NULL, NULL, 8.00, 1, 8),
(23, 2, 'Toddy frío', NULL, NULL, 6.50, 1, 9),
(24, 3, 'Manzanilla', NULL, NULL, 1.50, 1, 0),
(25, 3, 'Frutos Rojos', NULL, NULL, 1.50, 1, 1),
(26, 3, 'Té verde', NULL, NULL, 1.50, 1, 2),
(27, 3, 'Té Negro', NULL, NULL, 1.50, 1, 3),
(28, 4, 'Jugo de parchita (Batido)', NULL, NULL, 5.00, 1, 0),
(29, 4, 'Jugo de melón (Batido)', NULL, NULL, 5.00, 1, 1),
(30, 4, 'Jugo de fresa (Batido)', NULL, NULL, 5.00, 1, 2),
(31, 4, 'Jugo de patilla (Batido)', NULL, NULL, 5.00, 1, 3),
(32, 4, 'Jugo de lechosa (Batido)', NULL, NULL, 5.00, 1, 4),
(33, 4, 'Jugo de piña (Batido)', NULL, NULL, 5.00, 1, 5),
(34, 4, 'Limonada', NULL, NULL, 6.00, 1, 6),
(35, 4, 'Merengada de piña', NULL, NULL, 7.00, 1, 7),
(36, 4, 'Merengada de fresa', NULL, NULL, 7.00, 1, 8),
(37, 4, 'Merengada de melón', NULL, NULL, 7.00, 1, 9),
(38, 4, 'Merengada de lechosa', NULL, NULL, 7.00, 1, 10),
(39, 4, 'Merengada de Samba', NULL, NULL, 8.00, 1, 11),
(40, 4, 'Merengada de Oreo', NULL, NULL, 8.00, 1, 12),
(41, 5, 'Bubble tea', '珍珠奶茶', NULL, 6.00, 1, 0),
(42, 5, 'Bubble tea de té verde', '柠檬清茶', NULL, 6.00, 1, 1),
(43, 5, 'Boya tea', '伯牙绝弦', NULL, 6.00, 1, 2),
(44, 5, 'Guihua tea', '桂馥兰香', NULL, 6.00, 1, 3),
(45, 5, 'Fusion tea', '烧仙草奶茶', NULL, 7.00, 1, 4),
(46, 5, 'Super fruta tea', '超级水果茶', NULL, 7.00, 1, 5),
(47, 5, 'Matcha', '抹茶奶茶', NULL, 7.00, 1, 6),
(48, 5, 'Fresa tea con coco', '草莓椰椰', NULL, 7.00, 1, 7),
(49, 5, 'Mango tea con coco', '芒果椰椰', NULL, 7.00, 1, 8),
(50, 5, 'Yogurt tea con fresa', '草莓益生菌', NULL, 7.00, 1, 9),
(51, 5, 'Yogurt tea con parchita', '百香果益生菌', NULL, 7.00, 1, 10),
(52, 5, 'Uva tea', '多肉葡萄', NULL, 7.00, 1, 11),
(53, 5, 'Naranja tea', '满杯香橙', NULL, 7.00, 1, 12),
(54, 5, 'Lemon tea', '柠檬茶', NULL, 4.50, 1, 13),
(55, 5, 'Lemon tea con parchita', '百香柠檬茶', NULL, 5.00, 1, 14),
(56, 6, 'Arepas', NULL, NULL, NULL, 1, 0),
(57, 6, 'Sandwich Deli', NULL, NULL, NULL, 1, 1),
(58, 6, 'Empanada', NULL, NULL, NULL, 1, 2),
(59, 7, 'Ensalada César', NULL, NULL, NULL, 1, 0),
(60, 7, 'Tequeños', NULL, NULL, 5.00, 1, 1),
(61, 7, 'Tortilla', NULL, NULL, 5.00, 1, 2),
(62, 7, 'Club house', NULL, NULL, 9.00, 1, 3),
(63, 7, 'Hamburguesa Crispi', NULL, NULL, 8.00, 1, 4),
(64, 7, 'Hamburguesa Coffee Factory', NULL, 'Lleva pan de molde de mantequilla con carne de 200gm, tocineta, queso amarillo, jamón y cebolla caramelizada.', 10.00, 1, 5),
(65, 7, 'Hamburguesa clásica', NULL, NULL, 7.00, 1, 6),
(66, 7, 'Papas fritas', NULL, NULL, 5.00, 1, 7),
(67, 7, 'Nuggets', NULL, NULL, 12.00, 1, 8),
(68, 8, 'Croquetas de pulpo', NULL, NULL, 14.00, 1, 0),
(69, 8, 'Enrollado de pollo', NULL, NULL, 8.00, 1, 1),
(70, 8, 'Cajita crocante', NULL, NULL, 9.50, 1, 2),
(71, 8, 'Cajita mixta', NULL, NULL, 9.50, 1, 3),
(72, 8, 'Cajita de batata', NULL, NULL, 5.00, 1, 4),
(73, 8, 'Croquetas curri', NULL, NULL, 8.00, 1, 5),
(74, 8, 'Maíz de guangdong', NULL, NULL, 8.00, 1, 6),
(75, 8, 'Liangban', NULL, NULL, 9.50, 1, 7),
(76, 8, 'Liangban de pollo', NULL, NULL, 8.50, 1, 8),
(77, 8, 'Sopa wonton', NULL, NULL, 8.00, 1, 9),
(78, 8, 'Sopa wonton de pescado', NULL, 'Wonton de pescado, masa de pescado rellena de cerdo y sopa de vegetales.', 12.00, 1, 10),
(79, 8, 'Sopa de pasta con carne', NULL, 'Pasta de salsa blanca de res guisada y sopa con lechuga.', 10.00, 1, 11),
(80, 8, 'Sopa de pasta', NULL, 'Pasta blanca gruesa con carne de cerdo y sopa de vegetales.', 10.00, 1, 12),
(81, 8, 'Sopa de pasta con pato', NULL, NULL, 12.00, 1, 13),
(82, 8, 'Sopa picante', NULL, 'Sopa de res al curry.', 12.00, 1, 14),
(83, 8, 'Sopa de pasta picante', NULL, 'Bowl de fideos picantes con cerdo, vegetales y huevo frito.', 12.00, 1, 15),
(84, 8, 'Pasta con salsa xo', NULL, NULL, 9.50, 1, 16),
(85, 8, 'Ravioli relleno de carne/cerdo', NULL, 'Raviolis rellenos de carne de cerdo y cebollín.', NULL, 1, 17),
(86, 8, 'Raviolis de maíz', NULL, 'Dumplings rellenos de carne de cerdo con maíz y zanahoria.', 8.00, 1, 18),
(87, 8, 'Pasta salteada', NULL, 'Fideos de arroz salteados con carne de res.', 10.00, 1, 19),
(88, 8, 'Arroz chino', NULL, NULL, 5.00, 1, 20),
(89, 8, 'Pollo broster', NULL, NULL, NULL, 1, 21),
(90, 8, 'Cotufa de pollo', NULL, NULL, 7.00, 1, 22);

INSERT INTO `producto_variante` (`idvariante`, `idproducto`, `nombre`, `precio`, `estatus`, `posicion`) VALUES
(1, 56, 'Carne Mechada', 3.50, 1, 0),
(2, 56, 'Pollo', 3.50, 1, 1),
(3, 56, 'Jamón y queso', 3.00, 1, 2),
(4, 57, 'Con huevo', 4.00, 1, 0),
(5, 57, 'Con pollo', 5.00, 1, 1),
(6, 58, 'Carne mechada', 3.00, 1, 0),
(7, 58, 'Pollo', 3.00, 1, 1),
(8, 58, 'Jamón y queso', 2.50, 1, 2),
(9, 59, 'Clásica', 8.00, 1, 0),
(10, 59, 'Con pollo', 9.50, 1, 1),
(11, 85, 'Pequeño (P)', 8.00, 1, 0),
(12, 85, 'Grande (G)', 10.00, 1, 1),
(13, 89, '8 piezas', 10.00, 1, 0),
(14, 89, '12 piezas', 13.00, 1, 1);

INSERT INTO `usuario` (`id`, `correo`, `contraseña`, `nombre`, `estatus`, `ultimo_ingreso`) VALUES
(1, 'admin@coffe_factory.local', '$2y$10$9aReGt13k9f7AYI3Z.KlxuC.DdOKJUTicGRs.9Uif7yn.BIdrU57.', 'Administrador', 1, NULL),
(2, 'cliente@coffe_factory.local', '$2y$10$VVygwP6kmHFnZilbFWYZyOHeg5G3DSYuBgyvCJY2zBI9dHpLngorK', 'Cliente Demo', 1, NULL);

INSERT INTO `tasa_cambio` (`idtasa`, `valor`, `fuente`, `consultada_en`) VALUES (1, 60.00, 'Oficial BCV • Inicial', '2026-12-19 20:16:02');
