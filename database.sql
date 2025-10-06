-- Create database (run this once in phpMyAdmin or MySQL client)
CREATE DATABASE IF NOT EXISTS `home_project_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `home_project_db`;

-- Companies table
CREATE TABLE IF NOT EXISTS `companies` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_name` VARCHAR(255) NOT NULL,
  `url` VARCHAR(512) NOT NULL,
  `payment` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
