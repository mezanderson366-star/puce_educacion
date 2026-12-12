-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 05-12-2026 a las 15:17:39
-- Versión del servidor: 8.4.7
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inventario_educacion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_bienes`
--

DROP TABLE IF EXISTS `tbl_bienes`;
CREATE TABLE IF NOT EXISTS `tbl_bienes` (
  `id_bien` int NOT NULL AUTO_INCREMENT,
  `cod_bien` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_bien` varchar(240) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ubi_bien` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `est_bien` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usu_bien` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pro_bien` int NOT NULL,
  PRIMARY KEY (`id_bien`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_bienes`
--

INSERT INTO `tbl_bienes` (`id_bien`, `cod_bien`, `nom_bien`, `ubi_bien`, `est_bien`, `usu_bien`, `pro_bien`) VALUES
(1, 'BIEN-000001', 'AUTOMOVIL', 'Santo Domingo', 'bueno', 'Anderson Meza', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_propietario_educacion`
--

DROP TABLE IF EXISTS `tbl_propietario_educacion`;
CREATE TABLE IF NOT EXISTS `tbl_propietario_educacion` (
  `idx_propietario` int NOT NULL AUTO_INCREMENT,
  `cex_propietario` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ape_propietario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_propietario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_propietario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tel_propietario` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idx_propietario`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tbl_propietario_educacion`
--

INSERT INTO `tbl_propietario_educacion` (`idx_propietario`, `cex_propietario`, `ape_propietario`, `nom_propietario`, `car_propietario`, `tel_propietario`) VALUES
(1, '2351074105', 'Meza Vizuete', 'Anderson Joel', 'Docente', '0967963621'),
(2, '8742022222', 'Morales', 'Mishell', 'Administrativo', '0987451236');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_usuarios` (login)
-- Usuario de prueba: admin / admin123
--

DROP TABLE IF EXISTS `tbl_usuarios`;
CREATE TABLE IF NOT EXISTS `tbl_usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `usu_usuario` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cla_usuario` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_usuario` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `uk_usu_usuario` (`usu_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `tbl_usuarios` (`usu_usuario`, `cla_usuario`, `nom_usuario`) VALUES
('admin', '$2y$10$6G/632.WM2EQyX1izH289u7BjXhChftBpCoieWdV88BT61CHyC9aS', 'Administrador');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
