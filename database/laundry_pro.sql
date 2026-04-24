-- SQL Dump untuk Laundry Pro
-- Created by Antigravity

CREATE DATABASE IF NOT EXISTS laundry_pro;
USE laundry_pro;

-- Tabel Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Services
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price_per_kg` decimal(12,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Duration Options
CREATE TABLE IF NOT EXISTS `duration_options` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `multiplier_price` decimal(5,2) NOT NULL DEFAULT 1.00,
  `estimated_hours` int(11) NOT NULL DEFAULT 72,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_address` text DEFAULT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `weight_kg` decimal(8,2) NOT NULL,
  `duration_option` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `voucher_code` varchar(255) DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `status` enum('pending','queued','washing','drying','ironing','packaging','ready','delivered') NOT NULL DEFAULT 'pending',
  `payment_proof` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Settings
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Awal (Seeds)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`) VALUES 
('Admin Laundry Pro', 'admin@laundry.com', '$2y$12$R.S0N6Q7.Uu5I8E5V7H2.e1V6R.f6U6O6O6O6O6O6O6O6O6O6', 'admin', NOW());

INSERT INTO `services` (`name`, `description`, `price_per_kg`, `image`, `is_active`, `created_at`) VALUES 
('Cuci Lipat', 'Cuci bersih dan lipat rapi.', 7000.00, 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?w=800&q=80', 1, NOW()),
('Cuci Setrika', 'Dicuci bersih dan disetrika licin.', 10000.00, 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=800&q=80', 1, NOW());

INSERT INTO `duration_options` (`name`, `label`, `multiplier_price`, `estimated_hours`, `created_at`) VALUES 
('Reguler', '3-4 Hari', 1.00, 72, NOW()),
('Same Day', 'Selesai Hari Ini', 1.30, 24, NOW()),
('Express', '8 Jam', 1.60, 8, NOW()),
('Super Express', '3 Jam', 2.00, 3, NOW()),
('Kilat', '1 Jam', 2.50, 1, NOW());

INSERT INTO `settings` (`key`, `value`, `created_at`) VALUES 
('business_name', 'Laundry Pro Indonesia', NOW()),
('business_tagline', 'Bersih, Wangi, Profesional', NOW()),
('business_whatsapp', '6281234567890', NOW()),
('fonnte_token', 'CpJ7L8M8TfwCVy2k2m6C', NOW());
