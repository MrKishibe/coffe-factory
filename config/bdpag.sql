-- bdpag.sql — Roles para la base de datos mseet_43772062_coffee (sql106.byetcluster.com)
-- Asigna el rol de administrador a admin@gmail.com y deja a los demás como usuario.
-- Ejecutar una sola vez en phpMyAdmin con la base mseet_43772062_coffee seleccionada.
-- Es idempotente: no duplica tablas, columnas, índices ni claves foráneas.

START TRANSACTION;

CREATE TABLE IF NOT EXISTS `rol` (
  `idrol` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `clave` varchar(20) NOT NULL COMMENT 'admin o usuario',
  `nombre` varchar(60) NOT NULL,
  PRIMARY KEY (`idrol`),
  UNIQUE KEY `uq_rol_clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rol` (`idrol`, `clave`, `nombre`) VALUES
(1, 'admin', 'Administrador'),
(2, 'usuario', 'Usuario')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`);

SET @tiene_columna = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuario' AND COLUMN_NAME = 'idrol'
);
SET @sql_col = IF(
  @tiene_columna = 0,
  'ALTER TABLE `usuario` ADD COLUMN `idrol` int(10) UNSIGNED NOT NULL DEFAULT 2 AFTER `id`',
  'SELECT 1'
);
PREPARE stmt_col FROM @sql_col;
EXECUTE stmt_col;
DEALLOCATE PREPARE stmt_col;

-- Roles: admin@gmail.com es administrador; wuxiaolin2020@gmail.com y el resto son usuario.
UPDATE `usuario` SET `idrol` = 2 WHERE `idrol` IS NULL OR `idrol` = 0;
UPDATE `usuario` SET `idrol` = 1 WHERE `correo` = 'admin@gmail.com';
UPDATE `usuario` SET `idrol` = 2 WHERE `correo` = 'wuxiaolin2020@gmail.com';

SET @tiene_indice = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuario' AND INDEX_NAME = 'idx_usuario_rol'
);
SET @sql_idx = IF(@tiene_indice = 0, 'ALTER TABLE `usuario` ADD KEY `idx_usuario_rol` (`idrol`)', 'SELECT 1');
PREPARE stmt_idx FROM @sql_idx;
EXECUTE stmt_idx;
DEALLOCATE PREPARE stmt_idx;

SET @tiene_fk = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuario'
    AND CONSTRAINT_NAME = 'fk_usuario_rol' AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk = IF(
  @tiene_fk = 0,
  'ALTER TABLE `usuario` ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`idrol`) REFERENCES `rol` (`idrol`) ON UPDATE CASCADE',
  'SELECT 1'
);
PREPARE stmt_fk FROM @sql_fk;
EXECUTE stmt_fk;
DEALLOCATE PREPARE stmt_fk;

COMMIT;

-- Verificación: admin@gmail.com con rol 'admin' y wuxiaolin2020@gmail.com con rol 'usuario'.
SELECT u.id, u.correo, u.idrol, r.clave AS rol
FROM `usuario` u
LEFT JOIN `rol` r ON r.idrol = u.idrol
ORDER BY u.id;
