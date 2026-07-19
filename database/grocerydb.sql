-- ============================================================================
-- ARTISAN GROCERY STORE MANAGEMENT SYSTEM - DATABASE DUMP
-- Database Name: grocerydb
-- MySQL / MariaDB Production Schema & Initial Seed Data
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `grocerydb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `grocerydb`;

-- ----------------------------------------------------------------------------
-- 1. USERS & ROLES TABLE
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `role` ENUM('Customer', 'Admin', 'Store Manager', 'Staff') NOT NULL DEFAULT 'Customer',
  `status` ENUM('Active', 'Inactive', 'Suspended') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `role`, `status`) VALUES
(1, 'Alex Mercer', 'alex.mercer@artisangrocer.com', '$2y$10$e8wN3K6A...hash', '+1 555-0100', 'Admin', 'Active'),
(2, 'Marcus Vance', 'marcus.v@artisangrocer.com', '$2y$10$k1wX9P2B...hash', '+1 555-0165', 'Store Manager', 'Active'),
(3, 'Sarah Jenkins', 'sarah.j@example.com', '$2y$10$m9qY1Z3C...hash', '+1 555-0174', 'Customer', 'Active'),
(4, 'Elena Ross', 'elena.ross@example.com', '$2y$10$p4rT8V4D...hash', '+1 555-0192', 'Customer', 'Active'),
(5, 'David Miller', 'david.m@example.com', '$2y$10$q5sU9W5E...hash', '+1 555-0183', 'Staff', 'Active');

-- ----------------------------------------------------------------------------
-- 2. CATEGORIES TABLE
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(80) NOT NULL,
  `tag` VARCHAR(40) DEFAULT 'ORGANIC',
  `icon` VARCHAR(20) DEFAULT '🍎',
  `stock_percent` INT DEFAULT 100,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`id`, `category_code`, `name`, `tag`, `icon`, `stock_percent`) VALUES
(1, 'CAT-01', 'Fruits', 'ORGANIC', '🍎', 80),
(2, 'CAT-02', 'Vegetables', 'FARM FRESH', '🥬', 50),
(3, 'CAT-03', 'Dairy & Eggs', 'COLD CHAIN', '🥛', 100),
(4, 'CAT-04', 'Bakery', 'DAILY BAKED', '🥐', 25),
(5, 'CAT-05', 'Pantry', 'ORGANIC', '🫒', 90),
(6, 'CAT-06', 'Beverages', 'COLD CHAIN', '🧃', 70);

-- ----------------------------------------------------------------------------
-- 3. BRANDS TABLE
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `brands`;
CREATE TABLE `brands` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `brand_code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(80) NOT NULL,
  `country` VARCHAR(50) DEFAULT 'United States',
  `logo` VARCHAR(10) DEFAULT '🌿',
  `rating` DECIMAL(3,2) DEFAULT 5.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `brands` (`id`, `brand_code`, `name`, `country`, `logo`, `rating`) VALUES
(1, 'BRD-01', 'Sunrise Farms', 'United States', '🚜', 4.90),
(2, 'BRD-02', 'Stone Mill Artisans', 'Canada', '🌾', 4.80),
(3, 'BRD-03', 'Valley Orchards', 'United States', '🌳', 5.00),
(4, 'BRD-04', 'Medina Groves', 'Spain', '🫒', 4.90),
(5, 'BRD-05', 'Green Earth', 'Germany', '🌱', 4.70);

-- ----------------------------------------------------------------------------
-- 4. PRODUCTS TABLE
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sku` VARCHAR(30) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `category_id` INT NOT NULL,
  `brand_id` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `original_price` DECIMAL(10,2) DEFAULT NULL,
  `quantity` INT NOT NULL DEFAULT 0,
  `min_threshold` INT NOT NULL DEFAULT 10,
  `unit` VARCHAR(30) DEFAULT '1 item',
  `rating` DECIMAL(3,2) DEFAULT 4.5,
  `status` ENUM('In Stock', 'Low Stock', 'Out of Stock', 'Expiring Soon') DEFAULT 'In Stock',
  `badge` VARCHAR(40) DEFAULT 'ORGANIC',
  `icon` VARCHAR(10) DEFAULT '🛍️',
  `expiry_date` DATE DEFAULT NULL,
  `barcode` VARCHAR(50) UNIQUE DEFAULT NULL,
  `is_organic` TINYINT(1) DEFAULT 1,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`id`, `sku`, `name`, `category_id`, `brand_id`, `price`, `original_price`, `quantity`, `min_threshold`, `unit`, `rating`, `status`, `badge`, `icon`, `expiry_date`, `barcode`, `is_organic`, `description`) VALUES
(1, 'PRD-9021', 'Farm Fresh Brown Eggs (12pk)', 3, 1, 6.49, 7.99, 12, 15, '12 pcs', 4.90, 'Low Stock', 'LOW STOCK', '🥚', '2026-08-05', '0123456789', 1, 'Pasture-raised, organic brown eggs rich in Omega-3.'),
(2, 'PRD-8842', 'Rustic Sourdough Loaf', 4, 2, 8.00, 9.50, 45, 20, '500g', 4.80, 'Expiring Soon', 'EXPIRING SOON', '🍞', '2026-07-19', '9876543210', 0, 'Slow-fermented 36-hour wild yeast sourdough.'),
(3, 'PRD-7715', 'Honeycrisp Apples (3lb)', 1, 3, 12.50, 14.00, 112, 30, '3 lb bag', 5.00, 'In Stock', 'FARM FRESH', '🍎', '2026-08-12', '5566778899', 1, 'Crisp, sweet, and juicy hand-picked organic Honeycrisp apples.'),
(4, 'PRD-4450', 'Cold Pressed Olive Oil', 5, 4, 24.00, 28.00, 28, 10, '750ml', 4.90, 'In Stock', 'ORGANIC', '🫒', '2027-01-15', '1122334455', 1, 'First cold-pressed extra virgin olive oil.');

-- ----------------------------------------------------------------------------
-- 5. ORDERS & ORDER ITEMS TABLE
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_number` VARCHAR(30) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `payment_method` VARCHAR(40) DEFAULT 'Credit Card',
  `payment_status` ENUM('Paid', 'Pending', 'Failed') DEFAULT 'Paid',
  `order_status` ENUM('Pending', 'Processing', 'Completed', 'Cancelled') DEFAULT 'Completed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `payment_method`, `payment_status`, `order_status`) VALUES
(1, 'ORD-9910', 4, 42.15, 'Credit Card', 'Paid', 'Completed'),
(2, 'ORD-9909', 5, 18.50, 'UPI', 'Paid', 'Completed'),
(3, 'ORD-9908', 3, 84.20, 'Credit Card', 'Paid', 'Processing');

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 3, 2, 12.50, 25.00),
(2, 1, 1, 2, 6.49, 12.98),
(3, 2, 2, 2, 8.00, 16.00);

-- ----------------------------------------------------------------------------
-- 6. SUPPLIERS & PURCHASES
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_code` VARCHAR(20) NOT NULL UNIQUE,
  `company_name` VARCHAR(120) NOT NULL,
  `contact_name` VARCHAR(80),
  `email` VARCHAR(100),
  `phone` VARCHAR(25),
  `category` VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `suppliers` (`id`, `supplier_code`, `company_name`, `contact_name`, `email`, `phone`, `category`) VALUES
(1, 'SUP-01', 'Organic Green Produce Ltd', 'John Smith', 'orders@organicgreen.com', '+1 800-555-01', 'Fresh Produce'),
(2, 'SUP-02', 'Dairy Craft Co.', 'Anna Becker', 'supply@dairycraft.com', '+1 800-555-02', 'Dairy & Cold Chain');

-- ----------------------------------------------------------------------------
-- 7. COUPONS & DISCOUNTS
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(30) NOT NULL UNIQUE,
  `discount_value` DECIMAL(10,2) NOT NULL,
  `discount_type` ENUM('PERCENT', 'FLAT') NOT NULL DEFAULT 'PERCENT',
  `min_spend` DECIMAL(10,2) DEFAULT 0.00,
  `is_active` TINYINT(1) DEFAULT 1,
  `usage_count` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `coupons` (`id`, `code`, `discount_value`, `discount_type`, `min_spend`, `is_active`, `usage_count`) VALUES
(1, 'ARTISAN10', 10.00, 'PERCENT', 30.00, 1, 142),
(2, 'FRESH20', 20.00, 'FLAT', 100.00, 1, 68);
