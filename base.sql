-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-12-2026 a las 21:16:47
-- Versión del servidor: 10.11.16-MariaDB
-- Versión de PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `base`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id` int(11) NOT NULL,
  `opinion` varchar(300) DEFAULT NULL,
  `calificacion` tinyint(1) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `juego_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generos`
--

CREATE TABLE `generos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `generos`
--

INSERT INTO `generos` (`id`, `nombre`) VALUES
(1, NULL),
(2, 'puzzles'),
(3, 'roguelike'),
(4, 'plataformas'),
(5, 'sandbox'),
(6, 'carreras');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `juegos`
--

CREATE TABLE `juegos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `portada` varchar(400) NOT NULL DEFAULT 'iconos/caratula.gif',
  `ruta` varchar(400) NOT NULL,
  `descripcion` varchar(400) DEFAULT NULL,
  `genero1_id` int(11) NOT NULL,
  `genero2_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `juegos`
--

INSERT INTO `juegos` (`id`, `nombre`, `portada`, `ruta`, `descripcion`, `genero1_id`, `genero2_id`, `usuario_id`) VALUES
(1, 'Tmod', 'iconos/caratula.gif', 'juegos/Tmod/index.html', 'v = volar _ shift = correr _ 1 al 9 = crear bloques _ z = destruir bloques _ tab = ver estadisticas', 5, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `foto` varchar(400) NOT NULL DEFAULT 'iconos/perfil.gif',
  `rol` tinyint(1) NOT NULL DEFAULT 0,
  `clave` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `foto`, `rol`, `clave`) VALUES
(1, 'Cyan', 'iconos/perfil.gif', 1, '$2y$12$qz6aKWK92lRczw6U44/T8u9Lv9UAI2LO7ESvf8vlKCh2WuzUgMS3m'),
(4, 'a', 'iconos/perfil.gif', 0, '$2y$12$mXi7cg9IyBMPaS/ggpFzY.cFY/OVVRLNbxZuWReY47muDXlFgerae'),
(5, 'as', 'https://www.google.com/search?q=img+html&sca_esv=07fdf34ac10a732f&rlz=1C1PNGE_enAR1119AR1119&sxsrf=AKL5yDiwTO8k0SZFMSlr6hhmGic51Xg6Tg%3A1796318290376&ei=UqQRa5XHFqaQ1sQPv6-G0QU&biw=1657&bih=799&oq=img+&gs_lp=Egxnd3Mtd2l6LXNlcnAiBGltZyAqCggBGIAEGIoFGEMyChAAGIAEGIoFGEMyChAAGIAEGIoFGEMyChAAGIAEGIoFGEMyChAAGIAEGIoFGEMyCxAuGIAEGMcBGNEDMgUQABiABDIHEAAYgAQYCjIFEAAYgAQyBxAAGIAEGAoyBxAAGIAEGApIgyxQ3AZYuRtw', 0, '$2y$12$9p1rb7yLW7Rt0CzW5dAQMuEfKv2NrTQMz1.isf0GsZEZ5uz5iXGdO');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `juego_id` (`juego_id`);

--
-- Indices de la tabla `generos`
--
ALTER TABLE `generos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `juegos`
--
ALTER TABLE `juegos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `genero1_id` (`genero1_id`),
  ADD KEY `genero2_id` (`genero2_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `generos`
--
ALTER TABLE `generos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `juegos`
--
ALTER TABLE `juegos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`juego_id`) REFERENCES `juegos` (`id`);

--
-- Filtros para la tabla `juegos`
--
ALTER TABLE `juegos`
  ADD CONSTRAINT `juegos_ibfk_1` FOREIGN KEY (`genero1_id`) REFERENCES `generos` (`id`),
  ADD CONSTRAINT `juegos_ibfk_2` FOREIGN KEY (`genero2_id`) REFERENCES `generos` (`id`),
  ADD CONSTRAINT `juegos_ibfk_3` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
