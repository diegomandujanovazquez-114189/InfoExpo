-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-07-2026 a las 20:34:28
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
-- Base de datos: `infoexpo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rolusuario`
--

CREATE TABLE `rolusuario` (
  `ID_Rol` int(11) NOT NULL COMMENT 'ID que identifica al tipo de usuario.',
  `Rol` varchar(30) DEFAULT NULL COMMENT 'Tipo de roles entre los usuarios.',
  `Descripcion` varchar(90) DEFAULT NULL COMMENT 'Descripcion del rol',
  `fechaOperacion` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y Hora en que se realizo el regsitro\r\n'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rolusuario`
--

INSERT INTO `rolusuario` (`ID_Rol`, `Rol`, `Descripcion`, `fechaOperacion`) VALUES
(1, 'Super Usuario', 'El usuario con mayor privilegio', '2026-07-09 02:26:41'),
(2, 'Usuario', 'Usuario con permisos limitados', '2026-07-11 03:25:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rolvisitante`
--

CREATE TABLE `rolvisitante` (
  `IDRolVisitante` int(11) NOT NULL COMMENT 'ID que identifica al rol del visitante',
  `nombreRol` varchar(50) NOT NULL COMMENT 'Nombre del rol'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rolvisitante`
--

INSERT INTO `rolvisitante` (`IDRolVisitante`, `nombreRol`) VALUES
(2, 'Admin'),
(3, 'Normal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `ID` int(11) NOT NULL COMMENT 'ID que identificara el usuario.',
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(80) NOT NULL COMMENT 'Correo electronico del ususario.',
  `password` varchar(255) NOT NULL,
  `ID_Rol` int(11) NOT NULL COMMENT 'Llave foranea que hace referencia al tipo de usuario',
  `fechaOperacion` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha en la que se realizo el regsirtro.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`ID`, `nombre`, `correo`, `password`, `ID_Rol`, `fechaOperacion`) VALUES
(2, 'Administrador', 'admin@infoexpo.com', '$2y$10$cvTzFB7qsBhDtXT6dv767uvGzZauZzFjCYzeDvL5nzlGUl17txvri', 1, '2026-07-11 02:40:49'),
(3, 'Usuario 1', 'usuario@infoexpo.com', '$2y$10$r7dFUp8go1gkc4M/vuL8qeRbI1rMsIo2PT.V04a/VIpJXAgNOV5QO', 2, '2026-07-11 23:02:53'),
(5, 'Ruben', 'ruben@gmail.com', '$2y$10$dixMje/GpCHcK48vPhFr8.bgLoGin/ZMiIXNLzEHT82tXC09yyhz.', 2, '2026-07-13 10:29:20'),
(6, 'sally', 'sally@gmail.com', '$2y$10$04jkVDKjTT3MymmJ5pDsO.AmhjWJiTompDTpxeHKjcIw/ziTUTIua', 2, '2026-07-13 17:14:09'),
(7, 'Joel Fulgencio', 'joel@gmail.com', '$2y$10$8.4WCHcJqyk5cKxiZrnUDuwNvVeTxJKvH2Sq.HFE3n3hfZPsgOmZa', 2, '2026-07-13 18:29:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visitante`
--

CREATE TABLE `visitante` (
  `IDVisitante` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellidos` varchar(120) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `telefono` varchar(10) NOT NULL,
  `fechaNacimiento` date NOT NULL,
  `password` varchar(255) NOT NULL,
  `IDRolVisitante` int(11) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fechaRegistro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `visitante`
--

INSERT INTO `visitante` (`IDVisitante`, `nombre`, `apellidos`, `correo`, `telefono`, `fechaNacimiento`, `password`, `IDRolVisitante`, `activo`, `fechaRegistro`) VALUES
(6, 'Eve', 'Weston', 'eve@gmail.com', '8978765434', '2026-07-01', '$2y$10$74vsV0t44UsRqgugaCWI1uqKPjzNyHSidxPM6pK2YEqhbtYe5Me6.', 2, 1, '2026-07-13 01:51:49'),
(7, 'ADO', 'ABO', 'adoabo@gmail.com', '4423837862', '2017-02-10', '$2y$10$5qLe3TP2x.VmMwOKqthLBOEM9oymb6IThohKmLP6rl8bagaSUCVHi', 3, 1, '2026-07-13 08:13:55'),
(9, 'Bell', 'Cranel', 'orario@gmail.com', '2113458734', '2026-07-09', '$2y$10$5hs/OQHJeHQzxl/m0FMuou8DvShXi8SfUWGNUrIN84jntxkCbxAse', 3, 1, '2026-07-13 16:28:11'),
(11, 'Vivian', 'Banshee', 'lovefaetonforever123@gmail.com', '9236541879', '2026-07-02', '$2y$10$qZFA9AXU93hdB5dGFX1KdugstInEXs8YTNcpwfG8z7AFOnIaWlub6', 2, 1, '2026-07-13 18:11:25');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `rolusuario`
--
ALTER TABLE `rolusuario`
  ADD PRIMARY KEY (`ID_Rol`);

--
-- Indices de la tabla `rolvisitante`
--
ALTER TABLE `rolvisitante`
  ADD PRIMARY KEY (`IDRolVisitante`),
  ADD UNIQUE KEY `nombreRol` (`nombreRol`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_usuario_rol` (`ID_Rol`);

--
-- Indices de la tabla `visitante`
--
ALTER TABLE `visitante`
  ADD PRIMARY KEY (`IDVisitante`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `telefono` (`telefono`),
  ADD KEY `FK_VisitanteRol` (`IDRolVisitante`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `rolusuario`
--
ALTER TABLE `rolusuario`
  MODIFY `ID_Rol` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID que identifica al tipo de usuario.', AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `rolvisitante`
--
ALTER TABLE `rolvisitante`
  MODIFY `IDRolVisitante` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID que identifica al rol del visitante', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID que identificara el usuario.', AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `visitante`
--
ALTER TABLE `visitante`
  MODIFY `IDVisitante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`ID_Rol`) REFERENCES `rolusuario` (`ID_Rol`);

--
-- Filtros para la tabla `visitante`
--
ALTER TABLE `visitante`
  ADD CONSTRAINT `FK_VisitanteRol` FOREIGN KEY (`IDRolVisitante`) REFERENCES `rolvisitante` (`IDRolVisitante`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
