-- Credit Cash full schema seed (MySQL)
-- Timezone app: America/Bogota
-- Fresh install: create empty DB, then run this file.
-- Default admin password is MD5('admin') = 21232f297a57a5a743894a0e4a801fc3 — change after install.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user` VARCHAR(100) NOT NULL,
  `password` VARCHAR(64) NOT NULL,
  `date` DATETIME DEFAULT NULL,
  `level` ENUM('admin','ventor') NOT NULL DEFAULT 'ventor',
  `status` VARCHAR(20) NOT NULL DEFAULT 'active',
  `location_exempt` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `clientes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(255) NOT NULL,
  `direccion` VARCHAR(500) DEFAULT NULL,
  `tel` VARCHAR(50) DEFAULT NULL,
  `ocupacion` VARCHAR(255) DEFAULT NULL,
  `documento_id` VARCHAR(64) DEFAULT NULL,
  `fotos` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_clientes_documento` (`documento_id`),
  KEY `idx_clientes_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cards` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATETIME DEFAULT NULL,
  `nombre` VARCHAR(255) DEFAULT NULL,
  `direccion` VARCHAR(500) DEFAULT NULL,
  `ocupacion` VARCHAR(255) DEFAULT NULL,
  `tel` VARCHAR(50) DEFAULT NULL,
  `prestamo` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `total` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `pago_diario` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `n_cuotas` INT NOT NULL DEFAULT 0,
  `saldo_pendiente` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `cuotas_restantes` INT NOT NULL DEFAULT 0,
  `id_ventor` INT UNSIGNED DEFAULT NULL,
  `id_cliente` INT UNSIGNED DEFAULT NULL,
  `id_card_origen` INT UNSIGNED DEFAULT NULL,
  `last_pay` DATETIME DEFAULT NULL,
  `val_last_pay` DECIMAL(14,2) DEFAULT 0,
  `casillas` TEXT DEFAULT NULL,
  `abono` TEXT DEFAULT NULL,
  `status` VARCHAR(10) NOT NULL DEFAULT '0',
  `pos` INT DEFAULT 0,
  `delayed_payments` INT DEFAULT 0,
  `lat` VARCHAR(32) DEFAULT NULL,
  `lng` VARCHAR(32) DEFAULT NULL,
  `location_link` VARCHAR(500) DEFAULT NULL,
  `fotos` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cards_ventor` (`id_ventor`),
  KEY `idx_cards_cliente` (`id_cliente`),
  KEY `idx_cards_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `casillas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATETIME DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `id_card` INT UNSIGNED DEFAULT NULL,
  `val` DECIMAL(14,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_casillas_card` (`id_card`),
  KEY `idx_casillas_user_date` (`id_user`,`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `gastos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(255) DEFAULT NULL,
  `monto` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `fecha` DATETIME DEFAULT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_gastos_user_fecha` (`id_user`,`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cuadre` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` INT UNSIGNED NOT NULL,
  `recogida` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `prestamos` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `gastos` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `caja` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `ci` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `ac` DECIMAL(14,2) NOT NULL DEFAULT 0,
  `cobrados` INT NOT NULL DEFAULT 0,
  `date` DATETIME DEFAULT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_cuadre_user_date` (`id_user`,`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `aporte_capital` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fecha` DATE DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `monto` DECIMAL(14,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_ac_user_fecha` (`id_user`,`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `capital_diario` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fecha` DATETIME DEFAULT NULL,
  `porcentaje` DECIMAL(14,2) DEFAULT 0,
  `caja` DECIMAL(14,2) DEFAULT 0,
  `capital_g` DECIMAL(14,2) DEFAULT 0,
  `id_ventor` INT UNSIGNED DEFAULT NULL,
  `aporte_c` DECIMAL(14,2) DEFAULT 0,
  `gastos` DECIMAL(14,2) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_cd_ventor_fecha` (`id_ventor`,`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `unpaids` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_card` INT UNSIGNED DEFAULT NULL,
  `date` DATETIME DEFAULT NULL,
  `created_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `value` DECIMAL(14,2) DEFAULT 0,
  `payed` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_unpaids_card` (`id_card`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `periodos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(150) NOT NULL,
  `fecha_inicio` DATE NOT NULL,
  `fecha_fin` DATE NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=open report, 0=closed',
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `metas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo` VARCHAR(40) NOT NULL COMMENT 'clientes_dia|prestamos_semana',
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
  `periodo_key` VARCHAR(20) NOT NULL COMMENT 'Y-m-d or Y-W',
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

INSERT INTO `users` (`id`,`user`,`password`,`date`,`level`,`status`,`location_exempt`)
VALUES (1,'admin','21232f297a57a5a743894a0e4a801fc3',NOW(),'admin','active',1)
ON DUPLICATE KEY UPDATE `user`=VALUES(`user`);

INSERT INTO `metas` (`tipo`,`nombre`,`activo`,`created_at`) VALUES
('clientes_dia','Clientes cobrados por dia',1,NOW()),
('prestamos_semana','Prestamos creados por semana',1,NOW())
ON DUPLICATE KEY UPDATE `nombre`=VALUES(`nombre`);

SET FOREIGN_KEY_CHECKS = 1;
