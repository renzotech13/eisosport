-- =====================================================
-- EISO SPORT — Esquema de base de datos
-- MySQL 5.7+ / MariaDB 10.2+
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------
-- USUARIOS DEL ADMIN
-- -----------------------------------------------------
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email`         VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `name`          VARCHAR(100) NOT NULL,
  `role`          ENUM('admin','editor') NOT NULL DEFAULT 'admin',
  `active`        TINYINT(1)   NOT NULL DEFAULT 1,
  `last_login_at` DATETIME     NULL DEFAULT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- CONFIGURACIÓN GENERAL DEL SITIO
-- -----------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `setting_key`   VARCHAR(100) NOT NULL,
  `setting_value` LONGTEXT     NULL,
  `setting_group` VARCHAR(50)  NOT NULL DEFAULT 'general',
  `setting_type`  ENUM('text','textarea','html','number','boolean','color','url','image') NOT NULL DEFAULT 'text',
  `label`         VARCHAR(150) NULL,
  `description`   VARCHAR(255) NULL,
  `position`      INT          NOT NULL DEFAULT 0,
  `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`),
  KEY `idx_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- PRODUCTOS — corazón del catálogo
-- -----------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id`                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sku`                 VARCHAR(50)  NULL,
  `slug`                VARCHAR(200) NOT NULL,
  `name`                VARCHAR(200) NOT NULL,
  `variant`             VARCHAR(200) NULL,
  `description_short`   VARCHAR(500) NULL,
  `description_long`    TEXT         NULL,

  -- Categorización principal (matchea con la columna "Carpeta" del Excel)
  `category`            ENUM('bancas','bancas-imp','racks','poleas','jaulas','mini-gyms',
                             'corredoras','bicicletas','elipticas','sets-pesas','combos',
                             'box-mma','steps','rollers','calistenia','yoga','bandas',
                             'accesorios','barras','discos','maletines','sogas','agilidad',
                             'accesorios-polea') NOT NULL,
  `audience`            ENUM('B2C','B2B','Both') NOT NULL DEFAULT 'B2C',

  -- DIMENSIONES y matching del quiz
  `largo_cm`            DECIMAL(7,1) NULL,
  `ancho_cm`            DECIMAL(7,1) NULL,
  `alto_cm`             DECIMAL(7,1) NULL,
  `peso_kg`             DECIMAL(7,2) NULL,
  `resistencia_kg`      INT          NULL,

  -- Matching del quiz (críticos)
  `espacio_categoria`   ENUM('small','medium','large','xl') NOT NULL DEFAULT 'small',
  `precio_categoria`    TINYINT      NOT NULL DEFAULT 2,
  -- 1 = hasta S/200 · 2 = S/200-600 · 3 = S/600-1500 · 4 = S/1500-3000 · 5 = +S/3000

  -- Precios (Eiso muestra precios)
  `precio_actual`       DECIMAL(10,2) NULL,
  `precio_antes`        DECIMAL(10,2) NULL, -- para mostrar tachado
  `precio_unitario`     VARCHAR(50)  NULL DEFAULT NULL, -- ej "POR KG", "PAR", etc.

  `materiales`          VARCHAR(300) NULL,
  `tiempo_entrega`      VARCHAR(50)  NULL DEFAULT 'Despacho a todo el Perú',

  -- Visualización
  `imagen_principal`    VARCHAR(255) NULL,
  `icon`                VARCHAR(50)  NOT NULL DEFAULT 'dumbbell',
  `tag`                 VARCHAR(50)  NULL, -- "Bestseller", "Pro", "Top low cost", etc.
  `position`            INT          NOT NULL DEFAULT 0,
  `featured`            TINYINT(1)   NOT NULL DEFAULT 0,
  `active`              TINYINT(1)   NOT NULL DEFAULT 1,

  `notas_internas`      TEXT         NULL,
  `created_at`          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`),
  UNIQUE KEY `uq_sku` (`sku`),
  KEY `idx_category` (`category`),
  KEY `idx_audience` (`audience`),
  KEY `idx_active` (`active`),
  KEY `idx_espacio` (`espacio_categoria`),
  KEY `idx_precio_cat` (`precio_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- M:N OBJETIVOS DEL PRODUCTO (para matching del quiz)
-- valores: muscle, weight-loss, strength, rehab, active, performance
-- -----------------------------------------------------
DROP TABLE IF EXISTS `product_goals`;
CREATE TABLE `product_goals` (
  `product_id` INT UNSIGNED NOT NULL,
  `goal`       VARCHAR(50)  NOT NULL,
  PRIMARY KEY (`product_id`, `goal`),
  KEY `idx_goal` (`goal`),
  CONSTRAINT `fk_pg_product` FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- M:N TIPOS DE NEGOCIO (B2B)
-- valores: gym, hotel, oficina, condominio, club, educativo, otro
-- -----------------------------------------------------
DROP TABLE IF EXISTS `product_business_types`;
CREATE TABLE `product_business_types` (
  `product_id`    INT UNSIGNED NOT NULL,
  `business_type` VARCHAR(50)  NOT NULL,
  PRIMARY KEY (`product_id`, `business_type`),
  KEY `idx_btype` (`business_type`),
  CONSTRAINT `fk_pbt_product` FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- IMÁGENES ADICIONALES POR PRODUCTO (galería)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `url`        VARCHAR(500) NOT NULL,
  `alt_text`   VARCHAR(200) NULL,
  `position`   INT          NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product` (`product_id`),
  CONSTRAINT `fk_pi_product` FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- TARJETAS DEL HERO (slider)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `slider_items`;
CREATE TABLE `slider_items` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(150) NOT NULL,
  `subtitle`   VARCHAR(255) NULL,
  `icon`       VARCHAR(50)  NULL,
  `position`   INT          NOT NULL DEFAULT 0,
  `active`     TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- LEADS (cotizaciones del quiz)
-- -----------------------------------------------------
DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `path`            ENUM('b2c','b2b') NOT NULL,
  `nombre`          VARCHAR(150) NOT NULL,
  `cargo`           VARCHAR(100) NULL,
  `empresa`         VARCHAR(150) NULL,
  `email`           VARCHAR(150) NOT NULL,
  `telefono`        VARCHAR(50)  NULL,
  `distrito`        VARCHAR(100) NULL,
  `mensaje`         TEXT         NULL,

  -- Respuestas B2C
  `objetivo`        VARCHAR(50)  NULL,
  `experiencia`     VARCHAR(50)  NULL,
  `frecuencia`      VARCHAR(50)  NULL,
  `espacio`         VARCHAR(50)  NULL,
  `presupuesto`     VARCHAR(50)  NULL,
  `urgencia`        VARCHAR(50)  NULL,

  -- Respuestas B2B
  `tipo_negocio`    VARCHAR(50)  NULL,
  `tamano_negocio`  VARCHAR(50)  NULL,
  `cantidad`        VARCHAR(50)  NULL,
  `etapa`           VARCHAR(50)  NULL,

  `producto_interesado` VARCHAR(200) NULL,

  `status`          ENUM('new','contacted','quoted','closed','lost') NOT NULL DEFAULT 'new',
  `notes`           TEXT         NULL,
  `ip_address`      VARCHAR(45)  NULL,
  `user_agent`      VARCHAR(500) NULL,
  `referer`         VARCHAR(500) NULL,
  `utm_source`      VARCHAR(100) NULL,
  `utm_medium`      VARCHAR(100) NULL,
  `utm_campaign`    VARCHAR(100) NULL,
  `created_at`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`status`),
  KEY `idx_path` (`path`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- LOG DE ACTIVIDAD
-- -----------------------------------------------------
DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED NULL,
  `action`      VARCHAR(100) NOT NULL,
  `target_type` VARCHAR(50)  NULL,
  `target_id`   INT UNSIGNED NULL,
  `details`     TEXT         NULL,
  `ip_address`  VARCHAR(45)  NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`)
    REFERENCES `admin_users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
