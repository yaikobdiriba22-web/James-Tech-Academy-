-- James Tech Solution & Academy - schema
-- Run once:
--   mysql -u root -p james_tech < db/schema.sql

CREATE DATABASE IF NOT EXISTS `james_tech`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `james_tech`;

-- Generic submissions table - stores contact, enrollment, quote, newsletter
CREATE TABLE IF NOT EXISTS `submissions` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type`       VARCHAR(32) NOT NULL,
  `payload`    JSON NOT NULL,
  `ip`         VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `lang`       VARCHAR(8)  DEFAULT 'en',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_type` (`type`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: courses catalog you can manage from a future admin panel
CREATE TABLE IF NOT EXISTS `courses` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug`        VARCHAR(80) NOT NULL,
  `name_en`     VARCHAR(160) NOT NULL,
  `name_om`     VARCHAR(160) NOT NULL,
  `name_am`     VARCHAR(160) NOT NULL,
  `desc_en`     TEXT NOT NULL,
  `desc_om`     TEXT NOT NULL,
  `desc_am`     TEXT NOT NULL,
  `age_min`     TINYINT UNSIGNED NOT NULL DEFAULT 7,
  `age_max`     TINYINT UNSIGNED NOT NULL DEFAULT 16,
  `icon`        VARCHAR(40) NOT NULL DEFAULT 'spark',
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: projects showcase
CREATE TABLE IF NOT EXISTS `projects` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug`        VARCHAR(80) NOT NULL,
  `name`        VARCHAR(160) NOT NULL,
  `category`    ENUM('web','mobile','school','design') NOT NULL DEFAULT 'web',
  `summary`     TEXT NOT NULL,
  `cover`       VARCHAR(255) DEFAULT NULL,
  `link`        VARCHAR(255) DEFAULT NULL,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author`     VARCHAR(120) NOT NULL,
  `role`       VARCHAR(120) DEFAULT NULL,
  `quote_en`   TEXT NOT NULL,
  `quote_om`   TEXT DEFAULT NULL,
  `quote_am`   TEXT DEFAULT NULL,
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
