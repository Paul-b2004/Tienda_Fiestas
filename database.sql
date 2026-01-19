-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-01-2026 a las 03:39:17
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
-- Base de datos: `tienda_fiestas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alquileres`
--

CREATE TABLE `alquileres` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `fecha_devolucion` date DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL CHECK (`precio` >= 0),
  `recargo` decimal(10,2) DEFAULT 0.00 CHECK (`recargo` >= 0),
  `total` decimal(10,2) NOT NULL CHECK (`total` >= 0),
  `estado` enum('activo','completado','cancelado') NOT NULL DEFAULT 'activo',
  `motivo_cancelacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alquileres`
--

INSERT INTO `alquileres` (`id`, `id_cliente`, `id_producto`, `fecha_inicio`, `fecha_fin`, `fecha_devolucion`, `precio`, `recargo`, `total`, `estado`, `motivo_cancelacion`) VALUES
(2, 2, 10, '2026-01-20', '2026-01-21', NULL, 300.00, 0.00, 300.00, 'activo', NULL),
(3, 2, 5, '2026-01-20', '2026-01-21', NULL, 240.00, 0.00, 240.00, 'cancelado', 'producto no disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL CHECK (`cantidad` > 0),
  `precio_unitario` decimal(10,2) NOT NULL CHECK (`precio_unitario` >= 0),
  `subtotal` decimal(10,2) NOT NULL CHECK (`subtotal` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 8, 3, 65.00, 195.00),
(2, 2, 8, 3, 65.00, 195.00),
(3, 3, 11, 1, 1.00, 1.00),
(4, 4, 11, 1, 1.00, 1.00),
(5, 5, 11, 3, 1.00, 3.00),
(6, 5, 12, 1, 5.00, 5.00),
(7, 6, 12, 3, 5.00, 15.00),
(8, 7, 4, 1, 55.00, 55.00),
(9, 8, 12, 1, 5.00, 5.00),
(10, 9, 11, 1, 1.00, 1.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL CHECK (`precio` >= 0),
  `stock` int(11) NOT NULL CHECK (`stock` >= 0),
  `tipo_evento` enum('cumpleanos','baby_shower','matrimonio','general') DEFAULT 'general',
  `categoria` enum('fiesta','alquiler') NOT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `tipo_evento`, `categoria`, `imagen`) VALUES
(1, 'Globos Multicolor Cumpleaños', 'Set de 100 globos de colores vibrantes', 19.99, 200, 'cumpleanos', 'fiesta', 'assets/img/productos/imágenes/globos_cumple.png'),
(2, 'Mantel Baby Shower Rosa', 'Mantel decorativo 3x2 metros con estampados de bebé', 35.00, 30, 'baby_shower', 'fiesta', 'assets/img/productos/imágenes/mantel_baby.jpg'),
(3, 'Arco de Globos Matrimonio', 'Arco elegante con 200 globos blancos y dorados', 150.00, 5, 'matrimonio', 'alquiler', 'assets/img/productos/imágenes/arco_matrimonio.jpg'),
(4, 'Centros de Mesa Infantiles', 'Set de 8 centros de mesa con personajes infantiles', 55.00, 24, 'cumpleanos', 'fiesta', 'assets/img/productos/imágenes/centros_mesa.jpg'),
(5, 'Sillas Tiffany Blanca', 'Set de 50 sillas Tiffany de plástico blanco', 120.00, 10, 'baby_shower', 'alquiler', 'assets/img/productos/imágenes/sillas_tiffany.jpg'),
(6, 'Kit Decoración Completa', 'Incluye guirnaldas, luces LED y manteles', 200.00, 15, 'matrimonio', 'alquiler', 'assets/img/productos/imágenes/kit_decoracion.jpg'),
(7, 'Piñata Gigante Números', 'Piñata en forma de número con dulces surtidos', 25.00, 20, 'general', 'fiesta', 'assets/img/productos/imágenes/pinata_numero.jpg'),
(8, 'Vajilla Premium Desechable', 'Set de 100 platos, vasos y cubiertos desechables dorados', 65.00, 44, 'general', 'fiesta', 'assets/img/productos/imágenes/vajilla_dorada.jpg'),
(9, 'Mesa Principal Redonda', 'Mesa redonda 1.5m con mantel incluido', 80.00, 8, 'general', 'alquiler', 'assets/img/productos/imágenes/mesa_principal.jpg'),
(10, 'Equipo de Sonido Profesional', '4 bocinas, mezcladora y 2 micrófonos inalámbricos', 150.00, 3, 'general', 'alquiler', 'assets/img/productos/imágenes/equipo_sonido.jpg'),
(11, 'globos', 'son globos xd', 1.00, 95, 'general', 'fiesta', 'assets/img/productos/696d3baa69f93.jpg'),
(12, 'globos', 'safasf', 5.00, 64, 'cumpleanos', 'fiesta', 'assets/img/productos/696d3bbfa45bb.png'),
(13, 'Palos de colores', 'palos para fiestas, como adornos', 1.00, 22, 'general', 'fiesta', 'assets/img/productos/696d95c64cd27.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `cedula` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','cliente') NOT NULL DEFAULT 'cliente',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `cedula`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Admin', 'Principal', '0000000000', 'admin@tienda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-01-18 14:20:12'),
(2, 'Adrian', 'sagñay', '0655646412', 'raftdaqui@gmail.com', '$2y$10$4q5OeRJjtaE0BtH/wKYMiO4X3kA0byZwlXnremz9lPk/lFoGRyJxS', 'cliente', '2026-01-18 14:30:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL CHECK (`total` >= 0),
  `metodo_pago` enum('efectivo','transferencia') NOT NULL DEFAULT 'efectivo',
  `estado` enum('pendiente','completado','cancelado') NOT NULL DEFAULT 'pendiente',
  `comprobante_pago` varchar(255) DEFAULT NULL,
  `fecha_pago` datetime DEFAULT NULL,
  `notas_admin` text DEFAULT NULL,
  `recibo_pdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `id_cliente`, `fecha`, `total`, `metodo_pago`, `estado`, `comprobante_pago`, `fecha_pago`, `notas_admin`, `recibo_pdf`) VALUES
(1, 2, '2026-01-18 14:31:00', 195.00, 'efectivo', 'pendiente', NULL, NULL, NULL, NULL),
(2, 2, '2026-01-18 14:31:04', 195.00, 'efectivo', 'pendiente', NULL, NULL, NULL, NULL),
(3, 2, '2026-01-18 16:56:13', 1.00, 'efectivo', 'pendiente', NULL, NULL, NULL, NULL),
(4, 2, '2026-01-18 16:56:39', 1.00, 'transferencia', 'pendiente', NULL, NULL, NULL, NULL),
(5, 2, '2026-01-18 19:48:22', 8.00, 'efectivo', 'completado', NULL, '2026-01-19 03:30:56', '', NULL),
(6, 2, '2026-01-18 20:04:04', 15.00, 'efectivo', 'cancelado', NULL, NULL, 'no se comprobo el pago', NULL),
(7, 2, '2026-01-18 20:05:02', 55.00, 'efectivo', 'completado', NULL, '2026-01-19 02:41:59', '', NULL),
(8, 2, '2026-01-18 20:10:20', 5.00, 'efectivo', 'completado', NULL, '2026-01-19 02:41:55', '', NULL),
(9, 2, '2026-01-18 20:25:37', 1.00, 'transferencia', 'cancelado', NULL, NULL, 'falta dinero', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alquileres`
--
ALTER TABLE `alquileres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_alquiler_cliente` (`id_cliente`),
  ADD KEY `idx_alquiler_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_producto_categoria` (`categoria`),
  ADD KEY `idx_producto_tipo_evento` (`tipo_evento`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_usuario_rol` (`rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_venta_cliente` (`id_cliente`),
  ADD KEY `idx_venta_estado` (`estado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alquileres`
--
ALTER TABLE `alquileres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alquileres`
--
ALTER TABLE `alquileres`
  ADD CONSTRAINT `alquileres_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `alquileres_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
