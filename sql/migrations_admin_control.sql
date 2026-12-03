-- Incremental migration for existing Credit Cash databases
-- Run once on existing DBs. Ignore "Duplicate column" errors if partially applied.

SET NAMES utf8mb4;

ALTER TABLE `users`
  ADD COLUMN `location_exempt` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`;

ALTER TABLE `cuadre`
  ADD COLUMN `cobrados` INT NOT NULL DEFAULT 0 AFTER `ac`;

-- Run one-by-one; ignore Duplicate column errors on re-run
ALTER TABLE `clientes` ADD COLUMN `direccion` VARCHAR(500) DEFAULT NULL AFTER `nombre`;
ALTER TABLE `clientes` ADD COLUMN `tel` VARCHAR(50) DEFAULT NULL AFTER `direccion`;
ALTER TABLE `clientes` ADD COLUMN `ocupacion` VARCHAR(255) DEFAULT NULL AFTER `tel`;
ALTER TABLE `clientes` ADD COLUMN `documento_id` VARCHAR(64) DEFAULT NULL AFTER `ocupacion`;
ALTER TABLE `clientes` ADD COLUMN `fotos` TEXT DEFAULT NULL AFTER `documento_id`;
ALTER TABLE `clientes` ADD COLUMN `created_at` DATETIME DEFAULT NULL AFTER `fotos`;
ALTER TABLE `clientes` ADD COLUMN `updated_at` DATETIME DEFAULT NULL AFTER `created_at`;

ALTER TABLE `cards` ADD COLUMN `id_cliente` INT UNSIGNED DEFAULT NULL AFTER `id_ventor`;
ALTER TABLE `cards` ADD COLUMN `id_card_origen` INT UNSIGNED DEFAULT NULL AFTER `id_cliente`;

CREATE TABLE IF NOT EXISTS `periodos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(150) NOT NULL,
  `fecha_inicio` DATE NOT NULL,
  `fecha_fin` DATE NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `metas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo` VARCHAR(40) NOT NULL,
  `nombre` VARCHAR(150) NOT NULL,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_metas_tipo` (`tipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `meta_niveles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_meta` INT UNSIGNED NOT NULL,
  `umbral` DECIMAL(14,2) NOT NULL,
  `puntos` INT NOT NULL DEFAULT 0,
  `orden` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_meta_niveles_meta` (`id_meta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `meta_puntos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` INT UNSIGNED NOT NULL,
  `id_meta` INT UNSIGNED NOT NULL,
  `periodo_key` VARCHAR(20) NOT NULL,
  `valor_alcanzado` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `puntos` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_meta_puntos` (`id_user`,`id_meta`,`periodo_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user_locations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` INT UNSIGNED NOT NULL,
  `lat` DECIMAL(10,7) NOT NULL,
  `lng` DECIMAL(10,7) NOT NULL,
  `accuracy` DECIMAL(10,2) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_locations_user` (`id_user`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `metas` (`tipo`,`nombre`,`activo`,`created_at`)
SELECT 'clientes_dia','Clientes cobrados por dia',1,NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM metas WHERE tipo='clientes_dia');

INSERT INTO `metas` (`tipo`,`nombre`,`activo`,`created_at`)
SELECT 'prestamos_semana','Monto prestado por semana',1,NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM metas WHERE tipo='prestamos_semana');

-- Clarifica nombre visible: umbral = suma USD de cards.prestamo (no N tarjetas)
UPDATE metas SET nombre='Monto prestado por semana'
WHERE tipo='prestamos_semana'
  AND nombre IN ('Prestamos creados por semana','Prestamos / semana');
