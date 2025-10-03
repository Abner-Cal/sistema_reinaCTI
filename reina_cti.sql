-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 03-10-2025 a las 02:11:08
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
-- Base de datos: `reina_cti`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aspectos`
--

CREATE TABLE `aspectos` (
  `id_aspecto` int(11) NOT NULL,
  `id_etapa` int(11) NOT NULL,
  `nombre_aspecto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `aspectos`
--

INSERT INTO `aspectos` (`id_aspecto`, `id_etapa`, `nombre_aspecto`) VALUES
(1, 1, 'Carisma'),
(2, 1, 'Sonrisa'),
(3, 1, 'Modelaje'),
(4, 1, 'Elocuencia'),
(5, 1, 'Maquillaje'),
(6, 2, 'Autenticidad'),
(7, 2, 'Originalidad'),
(8, 2, 'Presentación'),
(9, 2, 'Peinado'),
(10, 2, 'Elgancia'),
(11, 3, 'Modelaje'),
(12, 3, 'Sonrisa'),
(13, 3, 'Representación'),
(14, 3, 'Dominio'),
(15, 3, 'Vestuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `candidatas`
--

CREATE TABLE `candidatas` (
  `id_candidata` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(100) DEFAULT NULL,
  `frase` text NOT NULL,
  `descripción` text NOT NULL,
  `fotografia` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `candidatas`
--

INSERT INTO `candidatas` (`id_candidata`, `nombre`, `carrera`, `frase`, `descripción`, `fotografia`) VALUES
(1, 'ANDREA DANIELA MORALES LÓPEZ', 'CHIQUIMULA', 'Nunca te rindas en la vida', 'ESTUDIANTE Y LOCUTORA', 0x363864646537373364373234365f416e647265612d4d6f72616c65732d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(2, 'ZOILA GABRIELA RODRÍGUEZ BUSTAMANTE', 'PETÉN', 'La fuerza esta en el interior de una misma', 'MADRE DE DOS HIJOS Y LICENCIADA', 0x363864646537396535643066335f5a6f696c612d526f6472696775657a2d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(3, 'MARCELA ALEJANDRA SEGURA VELASCO', 'BAJA VERAPAZ', 'La fuerza esta en el interior de una misma', 'MARKETING Y FOTOGRAFIA', 0x363864646537633965623963305f4d617263656c612d5365677572612d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(4, 'EMY PAMELA MONZÓN FRANCO', 'DEPARTAMENTO DE GUATEMALA', '\"Ser Miss Universo es ser un ejemplo de fuerza y esperanza.\"', 'LICENCIADA EN ADMINISTRACIÓN', 0x363864646537663134633232385f456d792d4d6f6e7a6f6e2d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(5, 'JESSICA PAOLA DEL ÁGUILA MONTERROSO', 'GUATEMALA', 'Sin importar lo que pase, nunca dejes de ser buena persona', 'ESTUDIANTE Y EXPERTA EN BELLEZA', 0x363864646538316366313133615f4a6573736963612d50616f6c612d64656c2d416775696c612d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(6, 'YAQUELINE VIRGINIA CONTRERAS JIMENÉZ', 'JALAPA', '\"No hay límites cuando crees en tu propósito.\"', 'ESTUDIANTE Y FUTBOLISTA', 0x363864646538353165386437635f59617175656c696e2d436f6e7472657261732d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(7, 'CRISTY DULCE BELÉN GÓMEZ MATHEU', 'QUETZALTENANGO', '\"Estoy aquí para cumplir un sueño y abrir caminos.\"', 'ESTUDIANTE Y MAQUILLISTA', 0x363864646538376265653334645f4372697374792d476f6d657a2d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270),
(8, 'NATHALY NICOLE ROSALES CASTILLO', 'SAN LUCAS SACATEPÉQUEZ', 'No caemos para rendirnos, caemos para aprender a levantarnos', 'ESTUDIANTE Y ESPECIALISTA EN BELLEZA', 0x363864646538616135313731665f4e6174616c792d4d6f72616c65732d63616e6469646174612d4d6973732d556e6976657273652d323032352e77656270);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `id_candidata` int(11) DEFAULT NULL,
  `id_etapa` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_configuracion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `id_candidata`, `id_etapa`, `activo`, `fecha_configuracion`) VALUES
(12, NULL, NULL, 0, '2025-09-18 00:40:40'),
(13, NULL, NULL, 0, '2025-09-18 00:41:12'),
(15, NULL, NULL, 0, '2025-09-18 00:45:33'),
(23, NULL, NULL, 0, '2025-09-18 00:59:46'),
(27, NULL, NULL, 0, '2025-09-18 01:05:19'),
(34, NULL, NULL, 0, '2025-09-18 01:20:10'),
(40, NULL, NULL, 0, '2025-09-18 01:26:15'),
(45, NULL, NULL, 0, '2025-09-18 01:29:15'),
(47, NULL, NULL, 0, '2025-09-18 01:29:48'),
(51, NULL, NULL, 0, '2025-09-18 01:35:39'),
(100, NULL, NULL, 0, '2025-09-30 23:06:45'),
(102, NULL, NULL, 0, '2025-09-30 23:07:03'),
(103, NULL, NULL, 0, '2025-09-30 23:38:56'),
(106, NULL, NULL, 0, '2025-09-30 23:57:15'),
(109, NULL, NULL, 0, '2025-10-01 00:01:50'),
(114, NULL, NULL, 0, '2025-10-01 00:12:30'),
(120, NULL, NULL, 0, '2025-10-01 01:04:02'),
(123, NULL, NULL, 0, '2025-10-01 01:05:02'),
(125, NULL, NULL, 0, '2025-10-01 01:08:00'),
(136, NULL, NULL, 0, '2025-10-01 04:35:00'),
(137, NULL, NULL, 0, '2025-10-01 04:35:07'),
(138, NULL, NULL, 0, '2025-10-01 04:35:41'),
(140, NULL, NULL, 0, '2025-10-01 04:39:03'),
(145, NULL, NULL, 0, '2025-10-01 04:40:07'),
(149, NULL, NULL, 0, '2025-10-01 04:44:43'),
(152, NULL, NULL, 0, '2025-10-01 13:25:02'),
(155, NULL, NULL, 0, '2025-10-01 13:32:28'),
(158, NULL, NULL, 0, '2025-10-01 17:51:42'),
(160, NULL, NULL, 0, '2025-10-01 17:56:27'),
(162, NULL, NULL, 0, '2025-10-01 17:58:55'),
(169, NULL, NULL, 0, '2025-10-02 00:01:49'),
(177, NULL, NULL, 0, '2025-10-02 01:34:57'),
(179, NULL, NULL, 0, '2025-10-02 01:37:26'),
(183, NULL, NULL, 0, '2025-10-02 01:39:41'),
(185, NULL, NULL, 0, '2025-10-02 02:10:10'),
(188, NULL, NULL, 0, '2025-10-02 02:31:07'),
(189, 1, 1, 0, '2025-10-02 03:23:15'),
(190, 2, 1, 0, '2025-10-02 03:23:52'),
(191, NULL, NULL, 0, '2025-10-02 03:24:20'),
(192, 8, 1, 0, '2025-10-02 03:36:31'),
(193, 1, 1, 0, '2025-10-02 03:42:49'),
(194, NULL, NULL, 0, '2025-10-02 03:43:43'),
(195, 4, 1, 0, '2025-10-02 03:44:03'),
(196, NULL, NULL, 0, '2025-10-02 03:44:30'),
(197, 6, 1, 0, '2025-10-02 03:44:37'),
(198, NULL, NULL, 0, '2025-10-02 03:46:34'),
(199, 1, 1, 0, '2025-10-02 03:46:43'),
(200, 1, 2, 0, '2025-10-02 03:58:38'),
(201, 7, 2, 0, '2025-10-02 03:58:50'),
(202, NULL, NULL, 0, '2025-10-02 03:59:04'),
(205, 1, 1, 0, '2025-10-02 04:08:36'),
(207, NULL, NULL, 0, '2025-10-02 04:11:08'),
(209, 1, 3, 0, '2025-10-02 04:12:25'),
(210, 1, 1, 0, '2025-10-02 04:14:17'),
(211, 7, 3, 0, '2025-10-02 04:19:34'),
(212, 3, 2, 0, '2025-10-02 04:21:05'),
(213, 3, 2, 0, '2025-10-02 04:24:28'),
(216, NULL, NULL, 0, '2025-10-02 04:32:41'),
(217, 5, 3, 0, '2025-10-02 04:33:10'),
(218, 5, 3, 0, '2025-10-02 04:34:51'),
(219, 1, 1, 0, '2025-10-02 04:34:58'),
(220, 1, 1, 0, '2025-10-02 04:35:34'),
(221, 1, 1, 0, '2025-10-02 04:37:35'),
(222, 2, 3, 0, '2025-10-02 04:37:41'),
(223, NULL, NULL, 0, '2025-10-02 04:38:38'),
(224, 1, 1, 0, '2025-10-02 04:39:30'),
(225, 2, 3, 0, '2025-10-02 04:44:24'),
(226, 8, 3, 0, '2025-10-02 04:45:52'),
(227, 4, 3, 0, '2025-10-02 04:46:14'),
(228, 3, 3, 0, '2025-10-02 04:51:25'),
(229, 7, 3, 0, '2025-10-02 04:55:27'),
(230, NULL, NULL, 0, '2025-10-02 04:56:53'),
(231, NULL, NULL, 0, '2025-10-02 04:57:25'),
(232, 4, 3, 0, '2025-10-02 05:02:41'),
(233, NULL, NULL, 0, '2025-10-02 05:03:06'),
(234, 5, 3, 0, '2025-10-02 05:03:33'),
(235, 1, 1, 0, '2025-10-02 05:13:15'),
(236, NULL, NULL, 0, '2025-10-02 05:14:02'),
(237, 1, 2, 0, '2025-10-02 05:17:56'),
(238, 6, 2, 0, '2025-10-02 05:52:29'),
(239, NULL, NULL, 0, '2025-10-02 05:52:45'),
(240, NULL, NULL, 0, '2025-10-02 05:55:38'),
(241, 5, 1, 0, '2025-10-02 06:02:48'),
(242, 2, 1, 0, '2025-10-02 06:02:56'),
(243, NULL, NULL, 0, '2025-10-02 06:03:01'),
(244, 1, 1, 0, '2025-10-02 06:18:43'),
(245, NULL, NULL, 0, '2025-10-02 06:18:51'),
(246, 2, 2, 0, '2025-10-02 06:35:23'),
(247, 2, 2, 0, '2025-10-02 06:42:12'),
(248, 7, 1, 0, '2025-10-02 06:43:28'),
(249, NULL, NULL, 0, '2025-10-02 06:43:39'),
(250, 3, 3, 0, '2025-10-02 06:43:58'),
(251, NULL, NULL, 0, '2025-10-02 06:44:04'),
(252, 7, 2, 0, '2025-10-02 06:45:22'),
(253, 4, 2, 0, '2025-10-02 06:49:54'),
(254, NULL, NULL, 0, '2025-10-02 06:50:03'),
(255, 3, 3, 0, '2025-10-02 06:52:59'),
(256, NULL, NULL, 0, '2025-10-02 06:53:07'),
(257, 1, 2, 0, '2025-10-02 07:19:35'),
(258, 5, 2, 0, '2025-10-02 07:42:14'),
(259, 5, 2, 0, '2025-10-02 07:45:44'),
(260, NULL, NULL, 0, '2025-10-02 07:45:51'),
(261, 7, 3, 0, '2025-10-02 07:46:43'),
(262, NULL, NULL, 0, '2025-10-02 07:46:50'),
(263, 3, 1, 0, '2025-10-02 07:56:26'),
(264, 3, 2, 0, '2025-10-02 14:00:23'),
(265, 1, 3, 0, '2025-10-02 14:00:32'),
(266, NULL, NULL, 0, '2025-10-02 14:00:36'),
(267, 2, 2, 0, '2025-10-02 14:04:20'),
(268, 4, 3, 0, '2025-10-02 14:04:45'),
(269, NULL, NULL, 0, '2025-10-02 14:04:55'),
(270, 4, 1, 0, '2025-10-02 14:09:37'),
(271, 6, 3, 0, '2025-10-02 14:22:25'),
(272, NULL, NULL, 0, '2025-10-02 14:22:45'),
(273, 4, 6, 0, '2025-10-02 14:24:22'),
(274, 2, 3, 0, '2025-10-02 14:29:25'),
(275, NULL, NULL, 0, '2025-10-02 14:29:40'),
(276, 2, 2, 0, '2025-10-02 14:41:21'),
(277, NULL, NULL, 0, '2025-10-02 14:41:28'),
(278, 4, 3, 0, '2025-10-02 14:44:54'),
(279, NULL, NULL, 0, '2025-10-02 14:45:12'),
(280, 2, 2, 0, '2025-10-02 14:49:32'),
(281, 3, 2, 0, '2025-10-02 14:49:57'),
(282, NULL, NULL, 0, '2025-10-02 14:50:03'),
(283, 1, 3, 0, '2025-10-02 14:59:39'),
(284, NULL, NULL, 0, '2025-10-02 22:17:24'),
(285, 7, 3, 0, '2025-10-02 22:17:32'),
(286, NULL, NULL, 0, '2025-10-02 22:37:12'),
(287, 1, 1, 1, '2025-10-02 22:41:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `etapa`
--

CREATE TABLE `etapa` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `descripción` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `etapa`
--

INSERT INTO `etapa` (`id`, `nombre`, `descripción`) VALUES
(1, 'GALA', 'VESTIDO ATRACTIVO'),
(2, 'FANTASIA', 'MAYA'),
(3, 'DEPORTES', 'DEPARTAMENTALES'),
(5, 'TRAJE DE NOCHE', 'VESTIDO LLAMATIVO DE FIESTA'),
(6, 'ORATORIA', 'MENSAJE ALUSIVO A LA PATRIA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `ID` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`ID`, `nombre_rol`) VALUES
(1, 'Admin'),
(2, 'Jurado1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID` int(11) NOT NULL,
  `Usuario` varchar(50) DEFAULT NULL,
  `Clave` int(11) DEFAULT NULL,
  `rol_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID`, `Usuario`, `Clave`, `rol_id`) VALUES
(1, 'Admin', 321, 1),
(2, 'Jurado1', 123, 2),
(3, 'Jurado2', 123, 2),
(4, 'Jurado3', 123, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `votacion`
--

CREATE TABLE `votacion` (
  `id_votacion` int(11) NOT NULL,
  `id_jurado` int(11) NOT NULL,
  `id_candidata` int(11) NOT NULL,
  `id_etapa` int(11) NOT NULL,
  `puntaje` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `votacion`
--

INSERT INTO `votacion` (`id_votacion`, `id_jurado`, `id_candidata`, `id_etapa`, `puntaje`) VALUES
(1, 2, 5, 3, 15.00),
(2, 2, 5, 3, 12.00),
(3, 2, 5, 3, 14.00),
(4, 4, 2, 3, 14.00),
(5, 4, 2, 3, 13.00),
(6, 4, 2, 3, 16.00),
(7, 4, 8, 3, 12.00),
(8, 4, 8, 3, 13.00),
(9, 4, 8, 3, 15.00),
(10, 4, 4, 3, 11.00),
(11, 4, 4, 3, 18.00),
(12, 4, 4, 3, 15.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `aspectos`
--
ALTER TABLE `aspectos`
  ADD PRIMARY KEY (`id_aspecto`),
  ADD KEY `id_etapa` (`id_etapa`);

--
-- Indices de la tabla `candidatas`
--
ALTER TABLE `candidatas`
  ADD PRIMARY KEY (`id_candidata`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_candidata` (`id_candidata`),
  ADD KEY `id_etapa` (`id_etapa`);

--
-- Indices de la tabla `etapa`
--
ALTER TABLE `etapa`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `rol_id` (`rol_id`);

--
-- Indices de la tabla `votacion`
--
ALTER TABLE `votacion`
  ADD PRIMARY KEY (`id_votacion`),
  ADD KEY `id_jurado` (`id_jurado`),
  ADD KEY `id_candidata` (`id_candidata`),
  ADD KEY `id_etapa` (`id_etapa`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `aspectos`
--
ALTER TABLE `aspectos`
  MODIFY `id_aspecto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `candidatas`
--
ALTER TABLE `candidatas`
  MODIFY `id_candidata` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=288;

--
-- AUTO_INCREMENT de la tabla `etapa`
--
ALTER TABLE `etapa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `votacion`
--
ALTER TABLE `votacion`
  MODIFY `id_votacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `aspectos`
--
ALTER TABLE `aspectos`
  ADD CONSTRAINT `aspectos_ibfk_1` FOREIGN KEY (`id_etapa`) REFERENCES `etapa` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD CONSTRAINT `configuracion_ibfk_1` FOREIGN KEY (`id_candidata`) REFERENCES `candidatas` (`id_candidata`) ON DELETE CASCADE,
  ADD CONSTRAINT `configuracion_ibfk_2` FOREIGN KEY (`id_etapa`) REFERENCES `etapa` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`ID`);

--
-- Filtros para la tabla `votacion`
--
ALTER TABLE `votacion`
  ADD CONSTRAINT `votacion_ibfk_1` FOREIGN KEY (`id_jurado`) REFERENCES `usuarios` (`ID`),
  ADD CONSTRAINT `votacion_ibfk_2` FOREIGN KEY (`id_candidata`) REFERENCES `candidatas` (`id_candidata`),
  ADD CONSTRAINT `votacion_ibfk_3` FOREIGN KEY (`id_etapa`) REFERENCES `etapa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
