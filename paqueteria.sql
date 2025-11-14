-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 13-11-2025 a las 04:45:43
-- Versión del servidor: 10.4.25-MariaDB
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `paqueteria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `camion_entrega`
--

CREATE TABLE `camion_entrega` (
  `id` int(11) NOT NULL,
  `matricula` varchar(15) NOT NULL,
  `capacidad_max_carga_kg` decimal(8,3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentariosContacto`
--

CREATE TABLE `comentariosContacto` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `comentario` text NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `comentariosContacto`
--

INSERT INTO `comentariosContacto` (`id`, `id_cliente`, `categoria`, `comentario`, `fecha`) VALUES
(1, 2, 'sugerencia', 'Hola', '2025-11-11 23:10:12'),
(2, 2, 'sugerencia', 'hff', '2025-11-11 23:20:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `rol` varchar(13) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id`, `id_usuario`, `rol`) VALUES
(1, 1, 'admin'),
(2, 2, 'recepcionista'),
(3, 3, 'recepcionista');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura`
--

CREATE TABLE `factura` (
  `id` int(11) NOT NULL,
  `id_registro_paquete` int(11) NOT NULL,
  `fecha_pago` datetime NOT NULL DEFAULT current_timestamp(),
  `tipo_pago` enum('efectivo','tarjeta') NOT NULL,
  `cantidad_recibida` decimal(8,3) NOT NULL,
  `cambio_devuelto` decimal(8,3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `factura`
--

INSERT INTO `factura` (`id`, `id_registro_paquete`, `fecha_pago`, `tipo_pago`, `cantidad_recibida`, `cambio_devuelto`) VALUES
(2, 2, '2025-11-12 21:00:43', 'tarjeta', '200.000', '50.000');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paquete`
--

CREATE TABLE `paquete` (
  `id` int(11) NOT NULL,
  `peso_kg` decimal(8,3) NOT NULL CHECK (`peso_kg` >= 0),
  `dimensionX_cm` decimal(8,3) NOT NULL CHECK (`dimensionX_cm` >= 0),
  `dimensionY_cm` decimal(8,3) NOT NULL CHECK (`dimensionY_cm` >= 0),
  `dimensionZ_cm` decimal(8,3) NOT NULL CHECK (`dimensionZ_cm` >= 0),
  `fragil` tinyint(1) DEFAULT 0,
  `contenido` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `paquete`
--

INSERT INTO `paquete` (`id`, `peso_kg`, `dimensionX_cm`, `dimensionY_cm`, `dimensionZ_cm`, `fragil`, `contenido`) VALUES
(1, '1.000', '10.000', '10.000', '10.000', 0, 'Un control de Xbox'),
(2, '20.000', '10.000', '10.000', '10.000', 1, 'Un vaso ');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recorrido`
--

CREATE TABLE `recorrido` (
  `id` int(11) NOT NULL,
  `id_camion` int(11) DEFAULT NULL,
  `id_transportista` int(11) DEFAULT NULL,
  `id_ruta` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_entrega`
--

CREATE TABLE `registro_entrega` (
  `id` int(11) NOT NULL,
  `fecha_entrega` datetime DEFAULT current_timestamp(),
  `nombre_receptor` varchar(45) DEFAULT NULL,
  `id_registro_paquete` int(11) DEFAULT NULL,
  `id_recorrido` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_paquete`
--

CREATE TABLE `registro_paquete` (
  `id` int(11) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `id_cliente` int(11) DEFAULT NULL,
  `costo_envio` decimal(8,3) DEFAULT NULL CHECK (`costo_envio` >= 50),
  `id_paquete` int(11) DEFAULT NULL,
  `id_recepcionista` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `registro_paquete`
--

INSERT INTO `registro_paquete` (`id`, `fecha_registro`, `id_cliente`, `costo_envio`, `id_paquete`, `id_recepcionista`) VALUES
(2, '2025-11-11 23:04:43', 2, '50.000', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ruta`
--

CREATE TABLE `ruta` (
  `id` int(11) NOT NULL,
  `nombre_ruta` varchar(20) NOT NULL,
  `recorrido` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `apellido` varchar(45) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_nacimiento` datetime DEFAULT NULL,
  `numero_telefono` varchar(10) DEFAULT NULL,
  `rol` varchar(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `apellido`, `correo`, `contrasena`, `fecha_nacimiento`, `numero_telefono`, `rol`) VALUES
(1, 'Capi', 'Bara', 'capi_admin@gmail.com', 'capi123', '2005-12-31 15:00:00', '6663339991', 'empleado'),
(2, 'El teso', 'Tesoso', 'teso@gmail.com', '12345', '2025-11-17 00:00:00', '1234567890', 'cliente'),
(3, 'Carlos Antonio', 'López Prieto', 'k@k', '$2y$10$b0PFgnU.6eRvR2NbAsBSMumrNR1ijIWEpoTupcnNRByWol5dUvMQ6', '2005-03-02 00:00:00', '2871513573', 'empleado'),
(9, 'kevin', 'velazquez', 'kgon@gmail.com', '$2y$10$slLf9foVTGKllh6UtILnauA3r0bxJgBs7AyGLQkZWH4Kg1nt1.UQK', '2005-02-24 00:00:00', '1234567891', 'cliente');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `camion_entrega`
--
ALTER TABLE `camion_entrega`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricula` (`matricula`);

--
-- Indices de la tabla `comentariosContacto`
--
ALTER TABLE `comentariosContacto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente_idx` (`id_cliente`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `factura`
--
ALTER TABLE `factura`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_registro_paquete` (`id_registro_paquete`);

--
-- Indices de la tabla `paquete`
--
ALTER TABLE `paquete`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recorrido`
--
ALTER TABLE `recorrido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_camion` (`id_camion`),
  ADD KEY `id_transportista` (`id_transportista`),
  ADD KEY `id_ruta` (`id_ruta`);

--
-- Indices de la tabla `registro_entrega`
--
ALTER TABLE `registro_entrega`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_registro_paquete` (`id_registro_paquete`),
  ADD KEY `id_recorrido` (`id_recorrido`);

--
-- Indices de la tabla `registro_paquete`
--
ALTER TABLE `registro_paquete`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_paquete` (`id_paquete`),
  ADD KEY `id_recepcionista` (`id_recepcionista`);

--
-- Indices de la tabla `ruta`
--
ALTER TABLE `ruta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `numero_telefono` (`numero_telefono`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `camion_entrega`
--
ALTER TABLE `camion_entrega`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `comentariosContacto`
--
ALTER TABLE `comentariosContacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `factura`
--
ALTER TABLE `factura`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `paquete`
--
ALTER TABLE `paquete`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `recorrido`
--
ALTER TABLE `recorrido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `registro_entrega`
--
ALTER TABLE `registro_entrega`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `registro_paquete`
--
ALTER TABLE `registro_paquete`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ruta`
--
ALTER TABLE `ruta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentariosContacto`
--
ALTER TABLE `comentariosContacto`
  ADD CONSTRAINT `fk_comentario_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD CONSTRAINT `empleado_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `factura`
--
ALTER TABLE `factura`
  ADD CONSTRAINT `factura_ibfk_1` FOREIGN KEY (`id_registro_paquete`) REFERENCES `registro_paquete` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `recorrido`
--
ALTER TABLE `recorrido`
  ADD CONSTRAINT `recorrido_ibfk_1` FOREIGN KEY (`id_camion`) REFERENCES `camion_entrega` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `recorrido_ibfk_2` FOREIGN KEY (`id_transportista`) REFERENCES `empleado` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `recorrido_ibfk_3` FOREIGN KEY (`id_ruta`) REFERENCES `ruta` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `registro_entrega`
--
ALTER TABLE `registro_entrega`
  ADD CONSTRAINT `registro_entrega_ibfk_1` FOREIGN KEY (`id_registro_paquete`) REFERENCES `registro_paquete` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `registro_entrega_ibfk_2` FOREIGN KEY (`id_recorrido`) REFERENCES `recorrido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `registro_paquete`
--
ALTER TABLE `registro_paquete`
  ADD CONSTRAINT `registro_paquete_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `registro_paquete_ibfk_2` FOREIGN KEY (`id_paquete`) REFERENCES `paquete` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `registro_paquete_ibfk_3` FOREIGN KEY (`id_recepcionista`) REFERENCES `empleado` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
