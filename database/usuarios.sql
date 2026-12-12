-- Tabla de usuarios para el login de GestiónPro.
-- Importar en phpMyAdmin dentro de la base `inventario_educacion`.
-- Usuario de prueba: admin / admin123 (la contraseña se guarda cifrada con password_hash).

USE `inventario_educacion`;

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
