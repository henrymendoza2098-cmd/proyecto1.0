-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-04-2026 a las 20:22:37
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
-- Base de datos: `gestionpediatrica`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agenda_cita`
--

CREATE TABLE `agenda_cita` (
  `id_cita` int(20) NOT NULL,
  `id_paciente` int(20) NOT NULL,
  `id_medico` int(20) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time(2) NOT NULL,
  `id_representante` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `agenda_cita`
--

INSERT INTO `agenda_cita` (`id_cita`, `id_paciente`, `id_medico`, `fecha`, `hora`, `id_representante`, `estado`) VALUES
(1, 5, 2, '2026-03-30', '07:15:00.00', 0, 0),
(2, 4, 9, '2026-03-12', '08:22:00.00', 0, 0),
(3, 5, 10, '2026-03-31', '20:34:00.00', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id_consulta` int(11) NOT NULL,
  `id_paciente` int(11) DEFAULT NULL,
  `id_medico` int(11) DEFAULT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `tratamiento` text DEFAULT NULL,
  `proxima_cita` date NOT NULL,
  `fecha_consulta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id_consulta`, `id_paciente`, `id_medico`, `motivo`, `diagnostico`, `tratamiento`, `proxima_cita`, `fecha_consulta`) VALUES
(1, 4, 8, 'consult1', 'aaaa', 'ssss', '2026-03-31', '2026-03-28 22:46:15'),
(2, 4, 8, 'consult2', 'eeee', 'dddd', '2026-04-01', '2026-03-28 22:50:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `genero`
--

CREATE TABLE `genero` (
  `id_genero` int(11) NOT NULL,
  `nombre_genero` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `genero`
--

INSERT INTO `genero` (`id_genero`, `nombre_genero`) VALUES
(1, 'masculino'),
(2, 'femenino');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente`
--

CREATE TABLE `paciente` (
  `id_paciente` int(11) NOT NULL,
  `id_representante` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `foto` varchar(300) NOT NULL,
  `edad` int(20) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `id_genero` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL,
  `id_medico` int(11) NOT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `talla` decimal(5,2) DEFAULT NULL,
  `imc` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `paciente`
--

INSERT INTO `paciente` (`id_paciente`, `id_representante`, `nombre_completo`, `foto`, `edad`, `fecha_nacimiento`, `id_genero`, `estado`, `id_medico`, `peso`, `talla`, `imc`) VALUES
(4, 19, 'maria', '', 5, '2026-03-25', 2, 0, 8, NULL, NULL, NULL),
(5, 20, 'daniel perez', '', 15, '2026-03-12', 1, 0, 8, NULL, NULL, NULL),
(6, 21, 'Jose Francisco', '', 2, '2024-01-03', 1, 0, 10, 7.04, 124.00, 4.58),
(7, 22, 'Henry', '', 1, '2025-02-13', 1, 1, 10, 12.00, 123.00, 7.93),
(8, 23, 'victor', '../../imagepet_crisis.jpg', 10, '2026-04-05', 1, 0, 8, 95.00, 130.00, 0.00),
(9, 24, 'victor2', '../imageFONDO2.jpg', 11, '2026-04-02', 1, 0, 8, 95.00, 112.00, 75.73),
(10, 25, 'pepa', 'image/633243335_1456647903127821_7181967845073057375_n.jpg', 22, '2026-04-02', 2, 0, 8, 121.00, 121.00, 82.64),
(11, 26, 'pepaaaa', '../image/633243335_1456647903127821_7181967845073057375_n.jpg', 11, '2026-04-02', 2, 0, 8, 95.00, 121.00, 64.89);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `representante`
--

CREATE TABLE `representante` (
  `id_representante` int(11) NOT NULL,
  `foto_tutor` varchar(300) NOT NULL,
  `nombre_representante` varchar(100) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `representante`
--

INSERT INTO `representante` (`id_representante`, `foto_tutor`, `nombre_representante`, `cedula`, `telefono`, `correo`) VALUES
(19, '', 'Mariana12', '30664420', '04121212112', 'a@a'),
(20, '', 'daniela perez', '2233232', '04121212112', 'danielita@gamil.com'),
(21, '', 'Mari ', '157438905', '48', 'udyagdya@gmail.com'),
(22, '', 'Marco', '23456789', '0416993456', 'lnyagdya@gmail.com'),
(23, '../../imagepet_hungry.jpg', 'juan', '30664430', '04121212111', 'juan@gamil.com'),
(24, ' ../imagefuego_naranja.gif - copia.gif', 'juan', '30664420', '04121212112', 'juan@gamil.com'),
(25, ' image/asasasas.PNG', 'anita la coja', '2233232', '04121212112', 'dsdaas@asdads'),
(26, ' ../image/FONDO2.jpg', 'pepitiricia', '22211111', '04121212112', 'anaaa@gamil.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre_rol` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre_rol`) VALUES
(1, 'Medico'),
(2, 'Asistente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `role_id`) VALUES
(2, 'juan', '$2y$10$v1yBe47qJtrJcgoNaXhWsOr9RDEdggIUSsQ50SDLgMNkS6.mUAucu', 1),
(8, 'asistente', '$2y$10$K8M86NtcvMrNiAfQxxtlfuvwLzB2gv28xrtoauJIq/JRCBr0ILyw.', 2),
(9, 'dr juanito lopez', '$2y$10$PORJ0f0j0iVVq7ru2xhZCOOQOci/8SFC4Keh101u/kqUFUqld6c8u', 1),
(10, 'admin', '$2y$10$yYYzflWYy3Yc0jjQOPuGKuNRbvg0tJ6zKqNi7/48g8wDf6KIkMoXm', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agenda_cita`
--
ALTER TABLE `agenda_cita`
  ADD PRIMARY KEY (`id_cita`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id_consulta`),
  ADD KEY `id_paciente` (`id_paciente`),
  ADD KEY `id_medico` (`id_medico`);

--
-- Indices de la tabla `genero`
--
ALTER TABLE `genero`
  ADD PRIMARY KEY (`id_genero`);

--
-- Indices de la tabla `paciente`
--
ALTER TABLE `paciente`
  ADD PRIMARY KEY (`id_paciente`),
  ADD KEY `paciente_ibfk_1` (`id_representante`),
  ADD KEY `paciente_ibfk_2` (`id_genero`),
  ADD KEY `paciente_ibfk_3` (`id_medico`);

--
-- Indices de la tabla `representante`
--
ALTER TABLE `representante`
  ADD PRIMARY KEY (`id_representante`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuarios_ibfk_1` (`role_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `agenda_cita`
--
ALTER TABLE `agenda_cita`
  MODIFY `id_cita` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id_consulta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `genero`
--
ALTER TABLE `genero`
  MODIFY `id_genero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `paciente`
--
ALTER TABLE `paciente`
  MODIFY `id_paciente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `representante`
--
ALTER TABLE `representante`
  MODIFY `id_representante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `consultas_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `paciente` (`id_paciente`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultas_ibfk_2` FOREIGN KEY (`id_medico`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `paciente`
--
ALTER TABLE `paciente`
  ADD CONSTRAINT `paciente_ibfk_1` FOREIGN KEY (`id_representante`) REFERENCES `representante` (`id_representante`),
  ADD CONSTRAINT `paciente_ibfk_2` FOREIGN KEY (`id_genero`) REFERENCES `genero` (`id_genero`),
  ADD CONSTRAINT `paciente_ibfk_3` FOREIGN KEY (`id_medico`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
