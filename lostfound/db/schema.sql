-- Create database (run once if needed)
CREATE DATABASE IF NOT EXISTS `lostfound` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `lostfound`;

-- Missing reports
CREATE TABLE IF NOT EXISTS `missing_reports` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`reporter_name` VARCHAR(120) NOT NULL,
	`reporter_email` VARCHAR(160) NOT NULL,
	`reporter_phone` VARCHAR(40) NULL,
	`subject_type` ENUM('item','person') NOT NULL DEFAULT 'item',
	`subject_title` VARCHAR(200) NOT NULL,
	`last_seen_date` DATE NULL,
	`last_seen_location` VARCHAR(255) NULL,
	`description` TEXT NULL,
	`reward` VARCHAR(60) NULL,
	`photo_path` VARCHAR(255) NULL,
	PRIMARY KEY (`id`),
	INDEX (`created_at`),
	INDEX (`subject_type`),
	INDEX (`subject_title`)
) ENGINE=InnoDB;

-- Found reports
CREATE TABLE IF NOT EXISTS `found_reports` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`reporter_name` VARCHAR(120) NOT NULL,
	`reporter_email` VARCHAR(160) NOT NULL,
	`reporter_phone` VARCHAR(40) NULL,
	`item_title` VARCHAR(200) NOT NULL,
	`found_date` DATE NULL,
	`found_location` VARCHAR(255) NULL,
	`how_found` TEXT NULL,
	`photo_path` VARCHAR(255) NULL,
	PRIMARY KEY (`id`),
	INDEX (`created_at`),
	INDEX (`item_title`)
) ENGINE=InnoDB;




