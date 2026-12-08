-- Aqarat Real Estate Database Schema
-- MySQL 8.0+ / MariaDB 10.5+
-- Character Set: utf8mb4, Collation: utf8mb4_unicode_ci

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Create database
CREATE DATABASE IF NOT EXISTS `aqarat`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `aqarat`;

-- =============================================
-- Table: users (Admin users)
-- =============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'editor') NOT NULL DEFAULT 'admin',
    `must_change_password` TINYINT(1) NOT NULL DEFAULT 1,
    `failed_attempts` INT UNSIGNED NOT NULL DEFAULT 0,
    `locked_until` DATETIME NULL DEFAULT NULL,
    `last_login_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    KEY `idx_locked_until` (`locked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: settings (Site configuration)
-- =============================================
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT NULL,
    `setting_type` ENUM('string', 'text', 'json', 'boolean', 'integer', 'color', 'file') NOT NULL DEFAULT 'string',
    `group_name` VARCHAR(50) NOT NULL DEFAULT 'general',
    `description` VARCHAR(255) NULL,
    `is_public` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_setting_key` (`setting_key`),
    KEY `idx_group` (`group_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: properties (Real estate listings)
-- =============================================
CREATE TABLE IF NOT EXISTS `properties` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `type` VARCHAR(50) NOT NULL COMMENT 'Property type: شقة, فيلا, أرض, محل, شاليه',
    `transaction_type` VARCHAR(20) NOT NULL COMMENT 'بيع, إيجار',
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL-friendly slug for clean URLs',
    `description` TEXT NULL,
    `price` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `currency` CHAR(3) NOT NULL DEFAULT 'EGP',
    `city` VARCHAR(100) NOT NULL,
    `bedrooms` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `bathrooms` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `area` DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Area in square meters',
    `floor` VARCHAR(50) NULL COMMENT 'Floor number or description',
    `finishing` VARCHAR(50) NULL COMMENT 'تشطيب كامل, نصف تشطيب, بدون تشطيب, سوبر لوكس',
    `images_json` JSON NULL COMMENT 'Array of image filenames',
    `featured` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('active', 'inactive', 'sold', 'rented') NOT NULL DEFAULT 'active',
    `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_type` (`type`),
    KEY `idx_transaction_type` (`transaction_type`),
    KEY `idx_city` (`city`),
    KEY `idx_featured` (`featured`),
    KEY `idx_price` (`price`),
    KEY `idx_created_at` (`created_at`),
    KEY `idx_status_type_city` (`status`, `type`, `city`),
    KEY `idx_slug` (`slug`),
    FULLTEXT KEY `ft_title_description` (`title`, `description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: property_images (Additional images with metadata)
-- =============================================
CREATE TABLE IF NOT EXISTS `property_images` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `property_id` INT UNSIGNED NOT NULL,
    `filename` VARCHAR(255) NOT NULL,
    `original_name` VARCHAR(255) NULL,
    `mime_type` VARCHAR(100) NOT NULL,
    `file_size` INT UNSIGNED NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_main` TINYINT(1) NOT NULL DEFAULT 0,
    `alt_text` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_property_id` (`property_id`),
    KEY `idx_sort_order` (`property_id`, `sort_order`),
    CONSTRAINT `fk_property_images_property` FOREIGN KEY (`property_id`)
        REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: rate_limits (Login/API rate limiting)
-- =============================================
CREATE TABLE IF NOT EXISTS `rate_limits` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `identifier` VARCHAR(255) NOT NULL COMMENT 'IP address or username',
    `type` VARCHAR(50) NOT NULL DEFAULT 'login' COMMENT 'login, api, contact',
    `attempts` INT UNSIGNED NOT NULL DEFAULT 0,
    `locked_until` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_identifier_type` (`identifier`, `type`),
    KEY `idx_locked_until` (`locked_until`),
    KEY `idx_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: contact_messages (Contact form submissions)
-- =============================================
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `subject` VARCHAR(200) NULL,
    `message` TEXT NOT NULL,
    `property_id` INT UNSIGNED NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('new', 'contacted', 'viewing', 'closed') NOT NULL DEFAULT 'new' COMMENT 'جديد, تم التواصل, معاينة, تم الإغلاق',
    `notes` TEXT NULL COMMENT 'ملاحظات السيلز',
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_is_read` (`is_read`),
    KEY `idx_created_at` (`created_at`),
    KEY `idx_property_id` (`property_id`),
    CONSTRAINT `fk_contact_messages_property` FOREIGN KEY (`property_id`)
        REFERENCES `properties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Views
-- =============================================

-- View: Active properties with main image
CREATE OR REPLACE VIEW `v_active_properties` AS
SELECT
    p.*,
    JSON_UNQUOTE(JSON_EXTRACT(p.images_json, '$[0]')) AS main_image
FROM `properties` p
WHERE p.status = 'active';

-- View: Property statistics
CREATE OR REPLACE VIEW `v_property_stats` AS
SELECT
    COUNT(*) AS total_properties,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_properties,
    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_properties,
    SUM(CASE WHEN status = 'sold' THEN 1 ELSE 0 END) AS sold_properties,
    SUM(CASE WHEN status = 'rented' THEN 1 ELSE 0 END) AS rented_properties,
    SUM(CASE WHEN featured = 1 THEN 1 ELSE 0 END) AS featured_properties,
    AVG(price) AS avg_price,
    MIN(price) AS min_price,
    MAX(price) AS max_price
FROM `properties`;

SET FOREIGN_KEY_CHECKS = 1;