-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-04-2026 a las 21:33:58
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
-- Base de datos: `finanzas_familiares`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ahorros`
--

CREATE TABLE `ahorros` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `nombre_caja` varchar(100) NOT NULL,
  `meta` decimal(10,2) NOT NULL,
  `monto_actual` decimal(10,2) DEFAULT 0.00,
  `fecha_limite` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ahorros`
--

INSERT INTO `ahorros` (`id`, `id_familia`, `nombre_caja`, `meta`, `monto_actual`, `fecha_limite`, `created_at`) VALUES
(1, 1, 'CARRO', 20000.00, 8.00, '2026-11-30', '2026-04-28 11:48:06'),
(2, 1, 'EMERGANCIA', 8000.00, 800.00, '0000-00-00', '2026-04-28 11:48:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_tdc`
--

CREATE TABLE `compras_tdc` (
  `id` int(11) NOT NULL,
  `id_tarjeta` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `monto_total` decimal(10,2) NOT NULL,
  `cuotas_totales` int(11) NOT NULL,
  `cuotas_pagadas` int(11) DEFAULT 0,
  `fecha_compra` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_correo`
--

CREATE TABLE `configuracion_correo` (
  `id` int(11) NOT NULL DEFAULT 1,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` int(11) NOT NULL,
  `smtp_user` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_encryption` varchar(10) DEFAULT 'tls',
  `email_from` varchar(255) NOT NULL,
  `nombre_from` varchar(100) DEFAULT 'Finanzas Familiares',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuracion_correo`
--

INSERT INTO `configuracion_correo` (`id`, `smtp_host`, `smtp_port`, `smtp_user`, `smtp_password`, `smtp_encryption`, `email_from`, `nombre_from`, `updated_at`) VALUES
(1, 'smtp.gmail.com', 587, 'ejemplo@gmail.com', 'contraseña', 'tls', 'ejemplo@gmail.com', 'Finanzas Familiares', '2026-04-24 20:34:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `familias`
--

CREATE TABLE `familias` (
  `id` int(11) NOT NULL,
  `nombre_familia` varchar(100) NOT NULL,
  `cantidad_integrantes` int(11) NOT NULL,
  `responsable_nombre` varchar(100) NOT NULL,
  `identificacion_responsable` varchar(50) NOT NULL,
  `saldo_inicial` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `familias`
--

INSERT INTO `familias` (`id`, `nombre_familia`, `cantidad_integrantes`, `responsable_nombre`, `identificacion_responsable`, `saldo_inicial`, `created_at`) VALUES
(1, 'Gomez Millan', 3, 'Carlos', '07264330982', 248.00, '2026-04-24 20:47:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos`
--

CREATE TABLE `gastos` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `categoria` enum('fijo','variable','servicio','ahorro') NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `pagado` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gastos`
--

INSERT INTO `gastos` (`id`, `id_familia`, `monto`, `fecha`, `categoria`, `descripcion`, `pagado`, `created_at`) VALUES
(2, 1, 800.00, '2026-05-15', 'fijo', 'MERCADO PRINCIPAL', 0, '2026-04-28 11:49:58'),
(3, 1, 200.00, '2026-04-20', 'fijo', 'MERCADO COMPLEMENTARIO', 0, '2026-04-28 11:50:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hipotecas`
--

CREATE TABLE `hipotecas` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `acreedor` varchar(100) NOT NULL,
  `monto_total` decimal(10,2) NOT NULL,
  `monto_restante` decimal(10,2) NOT NULL,
  `cuotas_totales` int(11) NOT NULL,
  `cuotas_restantes` int(11) NOT NULL,
  `valor_cuota` decimal(10,2) NOT NULL,
  `fecha_proximo_pago` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hipotecas`
--

INSERT INTO `hipotecas` (`id`, `id_familia`, `acreedor`, `monto_total`, `monto_restante`, `cuotas_totales`, `cuotas_restantes`, `valor_cuota`, `fecha_proximo_pago`, `created_at`) VALUES
(1, 1, 'Banco Caixa ', 186000.00, 182100.00, 420, 417, 1300.00, '2026-05-25', '2026-04-27 20:24:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos`
--

CREATE TABLE `ingresos` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `tipo` enum('fijo','variable') NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `periodicidad` enum('único','mensual','anual') DEFAULT 'único',
  `recibido` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ingresos`
--

INSERT INTO `ingresos` (`id`, `id_familia`, `monto`, `fecha`, `tipo`, `descripcion`, `periodicidad`, `recibido`, `created_at`) VALUES
(2, 1, 1656.67, '2026-05-10', 'fijo', 'Adelanto mensual', 'mensual', 0, '2026-04-28 11:42:25'),
(3, 1, 650.00, '2026-05-24', 'fijo', 'BOLSA DE FAMILIA FABIOLA', 'mensual', 0, '2026-04-28 11:43:33'),
(4, 1, 1900.00, '2026-04-30', 'fijo', 'CODEHCIU', 'mensual', 0, '2026-04-29 14:15:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preferencias_usuario`
--

CREATE TABLE `preferencias_usuario` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `modo_oscuro` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `preferencias_usuario`
--

INSERT INTO `preferencias_usuario` (`id`, `id_usuario`, `modo_oscuro`) VALUES
(1, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `acreedor` varchar(100) NOT NULL,
  `monto_total` decimal(10,2) NOT NULL,
  `monto_restante` decimal(10,2) NOT NULL,
  `cuotas_totales` int(11) NOT NULL,
  `cuotas_restantes` int(11) NOT NULL,
  `valor_cuota` decimal(10,2) NOT NULL,
  `fecha_proximo_pago` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id`, `id_familia`, `acreedor`, `monto_total`, `monto_restante`, `cuotas_totales`, `cuotas_restantes`, `valor_cuota`, `fecha_proximo_pago`, `created_at`) VALUES
(2, 1, 'Autecluz', 1700.00, 566.66, 6, 2, 283.33, '2026-05-11', '2026-04-27 20:20:20'),
(3, 1, 'CONSTRUCTORA', 47000.00, 46530.00, 300, 297, 156.66, '2026-05-10', '2026-04-28 11:46:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `pagado` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `id_familia`, `nombre`, `monto`, `fecha_vencimiento`, `pagado`, `created_at`) VALUES
(1, 1, 'ELECTRICIDAD', 228.00, '2026-05-10', 0, '2026-04-28 11:44:18'),
(3, 1, 'Vigilancia Motorizada', 30.00, '2026-04-30', 0, '2026-04-29 19:15:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarjetas_credito`
--

CREATE TABLE `tarjetas_credito` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `nombre_banco` varchar(100) NOT NULL,
  `limite_total` decimal(10,2) NOT NULL,
  `deuda_actual` decimal(10,2) DEFAULT 0.00,
  `fecha_corte` int(11) NOT NULL,
  `fecha_pago` int(11) NOT NULL,
  `cuotas_totales` int(11) DEFAULT 0,
  `cuotas_pagadas` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tarjetas_credito`
--

INSERT INTO `tarjetas_credito` (`id`, `id_familia`, `nombre_banco`, `limite_total`, `deuda_actual`, `fecha_corte`, `fecha_pago`, `cuotas_totales`, `cuotas_pagadas`, `created_at`) VALUES
(1, 1, 'Caixa', 4500.00, 0.00, 28, 28, 0, 0, '2026-04-27 20:10:56'),
(2, 1, 'NuBank', 50.00, 0.00, 16, 16, 0, 0, '2026-04-27 20:16:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `id_familia` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','miembro') DEFAULT 'miembro',
  `google_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `id_familia`, `nombre`, `email`, `password_hash`, `rol`, `google_id`, `created_at`) VALUES
(1, 1, 'CARLOS JAVIER GOMEZ RAMOS', 'carlosgomez2289@gmail.com', '$2y$10$5B/Zv32aqzHP0BP.Rrv/Oees0FjkjLvdMsL1I5UD12FQy2QO4Eo5O', 'admin', NULL, '2026-04-24 20:47:13');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ahorros`
--
ALTER TABLE `ahorros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `compras_tdc`
--
ALTER TABLE `compras_tdc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tarjeta` (`id_tarjeta`);

--
-- Indices de la tabla `configuracion_correo`
--
ALTER TABLE `configuracion_correo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `familias`
--
ALTER TABLE `familias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `hipotecas`
--
ALTER TABLE `hipotecas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `preferencias_usuario`
--
ALTER TABLE `preferencias_usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_usuario` (`id_usuario`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `tarjetas_credito`
--
ALTER TABLE `tarjetas_credito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_familia` (`id_familia`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_familia` (`id_familia`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ahorros`
--
ALTER TABLE `ahorros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `compras_tdc`
--
ALTER TABLE `compras_tdc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `familias`
--
ALTER TABLE `familias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `gastos`
--
ALTER TABLE `gastos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `hipotecas`
--
ALTER TABLE `hipotecas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `preferencias_usuario`
--
ALTER TABLE `preferencias_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tarjetas_credito`
--
ALTER TABLE `tarjetas_credito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ahorros`
--
ALTER TABLE `ahorros`
  ADD CONSTRAINT `ahorros_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras_tdc`
--
ALTER TABLE `compras_tdc`
  ADD CONSTRAINT `compras_tdc_ibfk_1` FOREIGN KEY (`id_tarjeta`) REFERENCES `tarjetas_credito` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD CONSTRAINT `gastos_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `hipotecas`
--
ALTER TABLE `hipotecas`
  ADD CONSTRAINT `hipotecas_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD CONSTRAINT `ingresos_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `preferencias_usuario`
--
ALTER TABLE `preferencias_usuario`
  ADD CONSTRAINT `preferencias_usuario_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD CONSTRAINT `servicios_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tarjetas_credito`
--
ALTER TABLE `tarjetas_credito`
  ADD CONSTRAINT `tarjetas_credito_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
