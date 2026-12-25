-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-12-2026 a las 20:15:15
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `coffe_factory`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `idcategoria` int(10) UNSIGNED NOT NULL,
  `nombrecategoria` varchar(120) NOT NULL,
  `estatus` tinyint(1) NOT NULL DEFAULT 1,
  `posicion` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`idcategoria`, `nombrecategoria`, `estatus`, `posicion`) VALUES
(1, 'Café', 1, 0),
(2, 'Café Frío', 1, 1),
(3, 'Infusiones', 1, 2),
(4, 'Bebidas Frías', 1, 3),
(5, 'Bubble Tea', 1, 4),
(6, 'Desayunos', 1, 5),
(7, 'Entradas', 1, 6),
(8, 'Comida China', 1, 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `idproducto` int(10) UNSIGNED NOT NULL,
  `idcategoria` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(160) NOT NULL,
  `nombrechino` varchar(160) DEFAULT NULL COMMENT 'Opcional: solo algunos productos',
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL COMMENT 'Nombre de archivo en assets/img/productos/',
  `precio` decimal(10,2) DEFAULT NULL COMMENT 'NULL cuando el producto tiene variantes',
  `estatus` tinyint(1) NOT NULL DEFAULT 1,
  `posicion` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`idproducto`, `idcategoria`, `nombre`, `nombrechino`, `descripcion`, `imagen`, `precio`, `estatus`, `posicion`) VALUES
(1, 1, 'Ristretto', NULL, 'Espresso corto, intenso y con más cuerpo.', NULL, 2.00, 1, 0),
(2, 1, 'Espresso', NULL, 'Café negro concentrado de aroma intenso y cuerpo equilibrado, servido en taza pequeña.', NULL, 2.00, 1, 1),
(3, 1, 'Lungo', NULL, 'Extracción de espresso más larga y suave, con mayor volumen y notas tostadas persistentes.', NULL, 2.00, 1, 2),
(4, 1, 'Guayoyo', NULL, 'Café negro colado al estilo venezolano, ligero, aromático y perfecto para tomar a cualquier hora.', NULL, 1.50, 1, 3),
(5, 1, 'Americano', NULL, 'Espresso diluido en agua caliente para una taza suave y reconfortante con todo el sabor del café.', NULL, 2.00, 1, 4),
(6, 1, 'Macchiato', NULL, 'Espresso intenso suavizado con un toque de leche vaporizada y espuma cremosa.', NULL, 2.50, 1, 5),
(7, 1, 'Latte', NULL, 'Espresso equilibrado con abundante leche vaporizada y una fina capa de espuma suave.', NULL, 3.00, 1, 6),
(8, 1, 'Latte vainilla', NULL, 'Cremoso café latte con un delicado toque dulce de vainilla.', NULL, 3.50, 1, 7),
(9, 1, 'Latte Macchiato', NULL, 'Capas de leche vaporizada y espuma coronadas con un shot de espresso recién hecho.', NULL, 3.00, 1, 8),
(10, 1, 'Capuccino', NULL, 'Clásica combinación de espresso, leche vaporizada y una generosa capa de espuma aterciopelada.', NULL, 3.00, 1, 9),
(11, 1, 'Mocaccino', NULL, 'Espresso con chocolate cremoso, leche vaporizada y espuma ligera en una mezcla dulce y equilibrada.', NULL, 3.50, 1, 10),
(12, 1, 'Bombon', NULL, 'Espresso intenso servido sobre una base dulce y cremosa de leche condensada.', NULL, 5.00, 1, 11),
(13, 1, 'Toddy', NULL, 'Bebida caliente y reconfortante a base de Toddy batido en leche cremosa.', NULL, 4.00, 1, 12),
(14, 2, 'Parchita coffee', NULL, 'Refrescante mezcla fría de espresso con el contraste ácido y tropical de la parchita.', NULL, 4.00, 1, 0),
(15, 2, 'Orange coffee', NULL, 'Espresso frío combinado con jugo de naranja natural para un perfil cítrico y brillante.', NULL, 4.00, 1, 1),
(16, 2, 'Aerocano', NULL, 'Espresso aireado con agua y hielo mediante vapor, de textura espumosa y suave.', NULL, 4.00, 1, 2),
(17, 2, 'Latte vainilla frío', NULL, 'Espresso con leche fría, hielo y un toque suave y dulce de vainilla.', NULL, 5.00, 1, 3),
(18, 2, 'Frapumoca', NULL, 'Bebida helada y batida de café, chocolate cremoso y leche con textura granizada.', NULL, 4.00, 1, 4),
(19, 2, 'Caramel Macchiato frío', NULL, 'Leche fría sobre hielo con espresso y un toque dulce de caramelo.', NULL, 5.00, 1, 5),
(20, 2, 'Frapucchino', NULL, 'Café espresso batido con leche y hielo hasta lograr una textura cremosa y refrescante.', NULL, 7.00, 1, 6),
(21, 2, 'Frapucchino de Samba', NULL, 'Versión helada y cremosa de café batido con el sabor a chocolate característico de la Samba.', NULL, 8.00, 1, 7),
(22, 2, 'Frapucchino de Oreo', NULL, 'Frapuccino cremoso batido con galleta Oreo para un toque crujiente y dulce.', NULL, 8.00, 1, 8),
(23, 2, 'Toddy frío', NULL, 'Clásico Toddy bien frío y espumoso batido con leche y hielo.', NULL, 6.50, 1, 9),
(24, 3, 'Manzanilla', NULL, 'Infusión caliente de flores de manzanilla, suave, aromática y reconfortante.', NULL, 1.50, 1, 0),
(25, 3, 'Frutos Rojos', NULL, 'Infusión caliente de sabor frutal, ligeramente ácida y de aroma intenso.', NULL, 1.50, 1, 1),
(26, 3, 'Té verde', NULL, 'Infusión ligera y fresca de hojas de té verde con notas herbales delicadas.', NULL, 1.50, 1, 2),
(27, 3, 'Té Negro', NULL, 'Infusión clásica de cuerpo medio, aroma profundo y carácter reconfortante.', NULL, 1.50, 1, 3),
(28, 4, 'Jugo de parchita (Batido)', NULL, 'Batido frío y refrescante de parchita natural con el balance justo entre dulce y ácido.', NULL, 5.00, 1, 0),
(29, 4, 'Jugo de melón (Batido)', NULL, 'Batido natural de melón fresco, suave, dulce y muy hidratante.', NULL, 5.00, 1, 1),
(30, 4, 'Jugo de fresa (Batido)', NULL, 'Batido cremoso y refrescante elaborado con fresas naturales.', NULL, 5.00, 1, 2),
(31, 4, 'Jugo de patilla (Batido)', NULL, 'Batido helado de patilla fresca, ligero, dulce e ideal para el calor.', NULL, 5.00, 1, 3),
(32, 4, 'Jugo de lechosa (Batido)', NULL, 'Batido suave y tropical de lechosa natural servido bien frío.', NULL, 5.00, 1, 4),
(33, 4, 'Jugo de piña (Batido)', NULL, 'Batido refrescante de piña natural con sabor dulce y toque cítrico.', NULL, 5.00, 1, 5),
(34, 4, 'Limonada', NULL, 'Bebida clásica preparada con limón fresco, agua bien fría y el punto justo de dulzor.', NULL, 6.00, 1, 6),
(35, 4, 'Merengada de piña', NULL, 'Bebida cremosa y fría batida con piña y leche hasta quedar espumosa.', NULL, 7.00, 1, 7),
(36, 4, 'Merengada de fresa', NULL, 'Clásica merengada fría, dulce y cremosa preparada con fresa.', NULL, 7.00, 1, 8),
(37, 4, 'Merengada de melón', NULL, 'Merengada suave y refrescante que combina leche fría con el dulzor del melón.', NULL, 7.00, 1, 9),
(38, 4, 'Merengada de lechosa', NULL, 'Cremosa merengada tropical elaborada con lechosa natural y leche bien fría.', NULL, 7.00, 1, 10),
(39, 4, 'Merengada de Samba', NULL, 'Merengada espesa y dulce batida con el sabor inconfundible de la Samba.', NULL, 8.00, 1, 11),
(40, 4, 'Merengada de Oreo', NULL, 'Merengada cremosa mezclada con galleta Oreo triturada.', NULL, 8.00, 1, 12),
(41, 5, 'Bubble tea', '珍珠奶茶', 'Clásico té frío con leche cremosa y perlas de tapioca masticables.', NULL, 6.00, 1, 0),
(42, 5, 'Bubble tea de té verde', '柠檬清茶', 'Té verde frío ligero y refrescante con un toque cítrico de limón.', NULL, 6.00, 1, 1),
(43, 5, 'Boya tea', '伯牙绝弦', 'Té de jazmín aromático combinado con leche fresca para un perfil floral y suave.', NULL, 6.00, 1, 2),
(44, 5, 'Guihua tea', '桂馥兰香', 'Té oolong aromatizado con flores de osmanthus mezclado con leche cremosa.', NULL, 6.00, 1, 3),
(45, 5, 'Fusion tea', '烧仙草奶茶', 'Té frío con leche acompañado de suave gelatina herbal al estilo asiático.', NULL, 7.00, 1, 4),
(46, 5, 'Super fruta tea', '超级水果茶', 'Infusión helada y refrescante con una mezcla de frutas frescas.', NULL, 7.00, 1, 5),
(47, 5, 'Matcha', '抹茶奶茶', 'Té verde matcha batido con leche para una bebida cremosa de notas herbales.', NULL, 7.00, 1, 6),
(48, 5, 'Fresa tea con coco', '草莓椰椰', 'Mezcla dulce y tropical de fresa con leche cremosa de coco.', NULL, 7.00, 1, 7),
(49, 5, 'Mango tea con coco', '芒果椰椰', 'Combinación refrescante de mango maduro y leche de coco bien fría.', NULL, 7.00, 1, 8),
(50, 5, 'Yogurt tea con fresa', '草莓益生菌', 'Bebida fría y ligera de yogur probiótico con toque dulce de fresa.', NULL, 7.00, 1, 9),
(51, 5, 'Yogurt tea con parchita', '百香果益生菌', 'Bebida refrescante de yogur probiótico con el ácido tropical de la parchita.', NULL, 7.00, 1, 10),
(52, 5, 'Uva tea', '多肉葡萄', 'Té frío afrutado con sabor intenso y pulpa de uva.', NULL, 7.00, 1, 11),
(53, 5, 'Naranja tea', '满杯香橙', 'Té helado rebosante de sabor cítrico a naranja fresca.', NULL, 7.00, 1, 12),
(54, 5, 'Lemon tea', '柠檬茶', 'Té frío clásico equilibrado con notas frescas de limón.', NULL, 4.50, 1, 13),
(55, 5, 'Lemon tea con parchita', '百香柠檬茶', 'Té frío cítrico que combina la frescura del limón con el toque tropical de la parchita.', NULL, 5.00, 1, 14),
(56, 6, 'Arepas', NULL, 'Tradicional arepa venezolana de maíz, dorada por fuera y suave por dentro, con el relleno de tu elección.', NULL, NULL, 1, 0),
(57, 6, 'Sandwich Deli', NULL, 'Sándwich preparado al momento en pan suave, servido con tu elección de huevo o pollo.', NULL, NULL, 1, 1),
(58, 6, 'Empanada', NULL, 'Clásica empanada crujiente de masa de maíz, frita al punto y rellena al gusto.', NULL, NULL, 1, 2),
(59, 7, 'Ensalada César', NULL, 'Ensalada fresca de lechuga crujiente con aderezo César, disponible clásica o con pollo.', NULL, NULL, 1, 0),
(60, 7, 'Tequeños', NULL, 'Deditos de masa crujiente rellenos de queso fundido, ideales para compartir.', NULL, 5.00, 1, 1),
(61, 7, 'Tortilla', NULL, 'Tortilla dorada y esponjosa preparada al momento.', NULL, 5.00, 1, 2),
(62, 7, 'Club house', NULL, 'Sándwich clásico de varios pisos en pan tostado con rellenos variados, vegetales frescos y salsas.', NULL, 9.00, 1, 3),
(63, 7, 'Hamburguesa Crispi', NULL, 'Hamburguesa de pollo empanizado crujiente en pan suave con vegetales frescos y salsa.', NULL, 8.00, 1, 4),
(64, 7, 'Hamburguesa Coffee Factory', NULL, 'Lleva pan de molde de mantequilla con carne de 200gm, tocineta, queso amarillo, jamón y cebolla caramelizada.', NULL, 10.00, 1, 5),
(65, 7, 'Hamburguesa clásica', NULL, 'Hamburguesa tradicional con carne a la plancha, queso, vegetales frescos y salsas en pan suave.', NULL, 7.00, 1, 6),
(66, 7, 'Papas fritas', NULL, 'Bastones de papa dorados y crujientes por fuera, suaves por dentro y sazonados al punto.', NULL, 5.00, 1, 7),
(67, 7, 'Nuggets', NULL, 'Trozos de pollo empanizados y dorados, crujientes por fuera y jugosos por dentro.', NULL, 12.00, 1, 8),
(68, 8, 'Croquetas de pulpo', NULL, 'Bocados salados de estilo asiático rellenos de pulpo, dorados por fuera y suaves por dentro.', NULL, 14.00, 1, 0),
(69, 8, 'Enrollado de pollo', NULL, 'Rollitos crujientes rellenos de pollo sazonado al estilo oriental.', NULL, 8.00, 1, 1),
(70, 8, 'Cajita crocante', NULL, 'Porción en cajita con selección de bocados dorados y crujientes.', NULL, 9.50, 1, 2),
(71, 8, 'Cajita mixta', NULL, 'Combinación variada de aperitivos orientales en una sola presentación para probar o compartir.', NULL, 9.50, 1, 3),
(72, 8, 'Cajita de batata', NULL, 'Porción de batata frita, crujiente por fuera y naturalmente dulce por dentro.', NULL, 5.00, 1, 4),
(73, 8, 'Croquetas curri', NULL, 'Croquetas doradas con relleno suave aromatizado con especias de curry.', NULL, 8.00, 1, 5),
(74, 8, 'Maíz de guangdong', NULL, 'Preparación aromática de maíz al estilo cantonés, ideal como entrada o acompañante.', NULL, 8.00, 1, 6),
(75, 8, 'Liangban', NULL, 'Entrada fría al estilo chino marinada en un aderezo ligero y aromático.', NULL, 9.50, 1, 7),
(76, 8, 'Liangban de pollo', NULL, 'Pollo servido frío con vegetales y aderezo oriental ligeramente especiado.', NULL, 8.50, 1, 8),
(77, 8, 'Sopa wonton', NULL, 'Caldo ligero y reconfortante con wontons rellenos y vegetales.', NULL, 8.00, 1, 9),
(78, 8, 'Sopa wonton de pescado', NULL, 'Wonton de pescado, masa de pescado rellena de cerdo y sopa de vegetales.', NULL, 12.00, 1, 10),
(79, 8, 'Sopa de pasta con carne', NULL, 'Pasta de salsa blanca de res guisada y sopa con lechuga.', NULL, 10.00, 1, 11),
(80, 8, 'Sopa de pasta', NULL, 'Pasta blanca gruesa con carne de cerdo y sopa de vegetales.', NULL, 10.00, 1, 12),
(81, 8, 'Sopa de pasta con pato', NULL, 'Bowl caliente de fideos en caldo aromático servido con carne de pato y vegetales.', NULL, 12.00, 1, 13),
(82, 8, 'Sopa picante', NULL, 'Sopa de res al curry.', NULL, 12.00, 1, 14),
(83, 8, 'Sopa de pasta picante', NULL, 'Bowl de fideos picantes con cerdo, vegetales y huevo frito.', NULL, 12.00, 1, 15),
(84, 8, 'Pasta con salsa xo', NULL, 'Fideos salteados al wok con salsa XO, preparación cantonesa de sabor intenso.', NULL, 9.50, 1, 16),
(85, 8, 'Ravioli relleno de carne/cerdo', NULL, 'Raviolis rellenos de carne de cerdo y cebollín.', NULL, NULL, 1, 17),
(86, 8, 'Raviolis de maíz', NULL, 'Dumplings rellenos de carne de cerdo con maíz y zanahoria.', NULL, 8.00, 1, 18),
(87, 8, 'Pasta salteada', NULL, 'Fideos de arroz salteados con carne de res.', NULL, 10.00, 1, 19),
(88, 8, 'Arroz chino', NULL, 'Clásico arroz frito salteado al wok con vegetales y sazón oriental.', NULL, 5.00, 1, 20),
(89, 8, 'Pollo broster', NULL, 'Piezas de pollo empanizadas y fritas, crujientes por fuera y jugosas por dentro, en 8 o 12 piezas.', NULL, NULL, 1, 21),
(90, 8, 'Cotufa de pollo', NULL, 'Pequeños trozos de pollo empanizados y dorados, crujientes e ideales para picar o compartir.', NULL, 7.00, 1, 22);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_variante`
--

CREATE TABLE `producto_variante` (
  `idvariante` int(10) UNSIGNED NOT NULL,
  `idproducto` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `estatus` tinyint(1) NOT NULL DEFAULT 1,
  `posicion` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto_variante`
--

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `idrol` int(10) UNSIGNED NOT NULL,
  `clave` varchar(20) NOT NULL COMMENT 'admin o usuario',
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`idrol`, `clave`, `nombre`) VALUES
(1, 'admin', 'Administrador'),
(2, 'usuario', 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(10) UNSIGNED NOT NULL,
  `idrol` int(10) UNSIGNED NOT NULL DEFAULT 2,
  `correo` varchar(190) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `nombre` varchar(120) DEFAULT NULL,
  `estatus` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_ingreso` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `idrol`, `correo`, `contraseña`, `nombre`, `estatus`, `ultimo_ingreso`) VALUES
(1, 1, 'admin@coffefactory.local', '$2y$10$9aReGt13k9f7AYI3Z.KlxuC.DdOKJUTicGRs.9Uif7yn.BIdrU57.', 'Administrador', 1, '2026-12-23 17:39:19');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`idcategoria`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`idproducto`),
  ADD KEY `idx_producto_categoria` (`idcategoria`);

--
-- Indices de la tabla `producto_variante`
--
ALTER TABLE `producto_variante`
  ADD PRIMARY KEY (`idvariante`),
  ADD KEY `idx_variante_producto` (`idproducto`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`idrol`),
  ADD UNIQUE KEY `uq_rol_clave` (`clave`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_usuario_correo` (`correo`),
  ADD KEY `idx_usuario_rol` (`idrol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `idrol` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `idcategoria` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `idproducto` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT de la tabla `producto_variante`
--
ALTER TABLE `producto_variante`
  MODIFY `idvariante` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`idcategoria`) REFERENCES `categoria` (`idcategoria`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `producto_variante`
--
ALTER TABLE `producto_variante`
  ADD CONSTRAINT `fk_variante_producto` FOREIGN KEY (`idproducto`) REFERENCES `producto` (`idproducto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`idrol`) REFERENCES `rol` (`idrol`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
