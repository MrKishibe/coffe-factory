-- Migración para bases de datos existentes de Coffee factory.
-- Agrega el catálogo de roles (admin, usuario) y la columna usuario.idrol.
-- Puede ejecutarse más de una vez sin duplicar tablas, columnas ni índices.
-- Importa este archivo en phpMyAdmin sobre la base `coffe_factory`.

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

-- La cuenta inicial existente pasa a ser administrador; las demás quedan como usuario.
UPDATE `usuario` SET `idrol` = 1 WHERE `correo` IN ('admin@coffefactory.local', 'admin@gmail.com');
UPDATE `usuario` SET `idrol` = 2 WHERE `idrol` IS NULL OR `idrol` = 0;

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
