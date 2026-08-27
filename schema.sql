-- ============================================================
-- Adopt a Plant Program — Database Schema
-- ============================================================
--
-- Run this once against your database
-- (u724192156_plantinventory, per config.php) if the tables
-- below do not already exist.
--
-- This is what makes the admin login work: admin-login.php
-- authenticates against the `admins` table, not against
-- admin_config.php (that file was unused legacy code and has
-- been removed).
--
-- ============================================================


-- ------------------------------------------------------------
-- admins  (accounts that can log into /admin.php)
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(191) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `admins_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Seed a default admin account so you can log in immediately.
--
--   username: admin
--   password: PlantAdmin#2026
--
-- IMPORTANT: log in and change this password right away
-- (or edit it from the new Admin Users page) — this hash is
-- public in this repo, so treat it as a temporary bootstrap
-- credential only.

INSERT INTO `admins` (`username`, `password_hash`)
SELECT 'admin', '$2b$10$zbFbzfE21f9aUEvY197eUOs9bc9EgNZig.B21qJp1M3.moRPGL9oG'
WHERE NOT EXISTS (
    SELECT 1 FROM `admins` WHERE `username` = 'admin'
);


-- ------------------------------------------------------------
-- plants  (the plant inventory records)
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `plants` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(64) NOT NULL,
    `common_name` VARCHAR(191) NULL,
    `scientific_name` VARCHAR(191) NULL,
    `campus` VARCHAR(191) NULL,
    `description` TEXT NULL,
    `uses` TEXT NULL,
    `assigned_unit` VARCHAR(191) NULL,
    `assigned_personnel` VARCHAR(191) NULL,
    `remarks` TEXT NULL,
    `image` VARCHAR(500) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `plants_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
