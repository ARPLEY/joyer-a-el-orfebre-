-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-06-2025 a las 21:02:32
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
-- Base de datos: `tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id`, `nombre`, `email`, `contrasena`, `rol`) VALUES
(1, 'Alvaro', 'admin@gmail.com', 'admin', 'adm'),
(2, 'Lian', 'admin3@gmail.com', 'admin', 'adm'),
(3, 'Lian', 'admin3@gmail.com', 'admin', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `unidades` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`id`, `cliente_id`, `producto_id`, `imagen`, `descripcion`, `unidades`, `cantidad`, `precio`, `total`) VALUES
(93, 10, 16, 'P1.png', 'Galletas sabor chispas de chocolate', 1, 1, 20.00, 20.00),
(96, 10, 16, 'CADENA-SERPIENTE.jpg', 'Anillo rubi', 1, 1, 2.00, 2.00),
(100, 10, 17, 'aretes.jpg', 'Galletas sabor vainilla', 1, 1, 20.00, 20.00),
(102, 3, 18, 'aretes.jpg', 'Galletas rellenas de mermelada', 1, 1, 20.00, 20.00),
(103, 3, 16, 'P1.png', 'Anillo rubi', 1, 1, 2.00, 2.00),
(104, 3, 17, 'aretes.jpg', 'Galletas sabor vainilla', 1, 1, 20.00, 20.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `apellido`, `direccion`, `email`, `contrasena`) VALUES
(2, 'ALVARO JESUS', 'GONZALEZ RAMIREZ', 'Colonia unidad antorchista', 'alok@gmail.com', 'cliente1'),
(3, 'Ramon', 'G M', 'zapotes #112', 'Ram@gmail.com', 'Ram12'),
(9, 'lian', 'Mendes', 'casimiro#12', 'lian12@gamil.com', 'lian'),
(10, 'Miguel Angel', 'Ruiz Barragán', 'cr3 #5-71', 'miguel09122007@gmail.com', '12345');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `cliente_id`, `producto_id`, `imagen`, `nombre`, `descripcion`, `cantidad`, `total`, `fecha`) VALUES
(29, 3, 16, '../images/p1.jpg', 'Galletas sabor chispas de chocolate', '', 1, 20.00, '2023-06-18'),
(30, 3, 17, '../images/p2.jpg', 'Galletas sabor vainilla', '', 1, 20.00, '2023-06-18'),
(31, 3, 16, '../images/p1.jpg', 'Galletas sabor chispas de chocolate', '', 1, 20.00, '2023-06-18'),
(32, 3, 17, '../images/p2.jpg', 'Galletas sabor vainilla', '', 1, 20.00, '2023-06-18'),
(33, 2, 16, '../images/p1.jpg', 'Galletas sabor chispas de chocolate', '', 1, 20.00, '2023-06-18'),
(34, 2, 17, '../images/p2.jpg', 'Galletas sabor vainilla', '', 1, 20.00, '2023-06-18'),
(35, 2, 18, '../images/p3.jpg', 'Galletas rellenas de mermelada', '', 1, 20.00, '2023-06-18'),
(36, 2, 16, '../imagenes/p1.jpg', 'Anillo rubi', '', 1, 2.00, '2025-05-14'),
(37, 2, 16, '../imagenes/p1.jpg', 'Anillo rubi', '', 1, 2.00, '2025-05-15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `numero_tarjeta` varchar(16) NOT NULL,
  `nombre_titular` varchar(100) NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `codigo_seguridad` varchar(3) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `numero_tarjeta`, `nombre_titular`, `fecha_vencimiento`, `codigo_seguridad`, `fecha_registro`) VALUES
(2, '5306554321123121', 'miguel ruiz', '0000-00-00', '087', '2025-05-15 21:07:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `activo` int(11) DEFAULT 1,
  `categoria` varchar(50) DEFAULT 'anillos'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `cantidad`, `activo`, `categoria`) VALUES
(16, 'Anillo rubi', 'peso 4gm color dorado', 2.00, 'P1.png', 5, 1, 'cadenas'),
(17, 'Galletas sabor vainilla', 'galletas naturales sabor vainilla', 20.00, 'aretes.jpg', 5, 1, 'aretes'),
(18, 'Galletas rellenas de mermelada', 'galletas sabor vainilla rellenas con mermelada de fresa', 20.00, 'CADENA-SERPIENTE.jpg', 5, 1, 'anillos'),
(19, 'Anillo corona 15´s casting', 'Oro amarillo 18k / Talla 7 1/2 / 2,9 Gr', 20.00, 'anillos/anillo de corona 1.jpg', 5, 1, 'anillos'),
(20, 'Galletas rellenas de mermelada de zarzamora', 'galletas sabor vainilla rellenas con mermelada de zarzamora', 20.00, '../imagenes/P1.jpg', 5, 1, 'anillos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tabla_contactos`
--

CREATE TABLE `tabla_contactos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `tabla_contactos`
--

INSERT INTO `tabla_contactos` (`id`, `nombre`, `email`, `mensaje`, `fecha_creacion`) VALUES
(3, 'miguel ', 'miguel09122007@gmail.com', 'hola tengo una duda ', '2025-05-13 22:12:18'),
(4, 'Miguel Angel', 'miguel09122007@gmail.com', 'hola ', '2025-06-09 18:16:22');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tabla_contactos`
--
ALTER TABLE `tabla_contactos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `tabla_contactos`
--
ALTER TABLE `tabla_contactos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
