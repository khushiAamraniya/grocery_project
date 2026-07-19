-- ============================================================================
-- GROCERY STORE MANAGEMENT SYSTEM - DATABASE SCHEMA
-- Database Name: grocery_store
-- Compatible with MySQL / MariaDB (PHP PDO)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `grocery_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `grocery_store`;

-- ----------------------------------------------------------------------------
-- 1. ADMINS TABLE
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `stock_history`;
DROP TABLE IF EXISTS `inventory`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `suppliers`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `admins`;
DROP TABLE IF EXISTS `settings`;

CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('Admin', 'Manager', 'Staff') NOT NULL DEFAULT 'Admin',
  `status` ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin User (Password: admin123)
INSERT INTO `admins` (`id`, `full_name`, `username`, `email`, `password_hash`, `role`, `status`) VALUES
(1, 'Super Admin', 'admin', 'admin@grocerystore.com', '$2y$10$8v/53T0B3NfO04rVvhVl6uH3b/B3l0yC.yJ7yT/B8/X1.5u.2m56m', 'Admin', 'Active');

-- ----------------------------------------------------------------------------
-- 2. CATEGORIES TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(80) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `tag` VARCHAR(40) DEFAULT 'ORGANIC',
  `icon` VARCHAR(20) DEFAULT '🍎',
  `stock_percent` INT DEFAULT 100,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`id`, `category_code`, `name`, `description`, `tag`, `icon`, `stock_percent`, `status`) VALUES
(1, 'CAT-01', 'Fruits', 'Fresh organic and local fruits', 'ORGANIC', '🍎', 85, 'Active'),
(2, 'CAT-02', 'Vegetables', 'Farm fresh organic vegetables', 'FARM FRESH', '🥬', 90, 'Active'),
(3, 'CAT-03', 'Dairy & Eggs', 'Milk, cheese, butter and eggs', 'COLD CHAIN', '🥛', 95, 'Active'),
(4, 'CAT-04', 'Bakery', 'Freshly baked breads and pastries', 'DAILY BAKED', '🥐', 70, 'Active'),
(5, 'CAT-05', 'Pantry', 'Grains, oils, and kitchen staples', 'ORGANIC', '🫒', 88, 'Active'),
(6, 'CAT-06', 'Beverages', 'Juices, teas, and healthy drinks', 'COLD CHAIN', '🧃', 60, 'Active');

-- ----------------------------------------------------------------------------
-- 3. SUPPLIERS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `suppliers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_code` VARCHAR(20) NOT NULL UNIQUE,
  `company_name` VARCHAR(120) NOT NULL,
  `contact_name` VARCHAR(80) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(25) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `category` VARCHAR(50) DEFAULT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `suppliers` (`id`, `supplier_code`, `company_name`, `contact_name`, `email`, `phone`, `address`, `category`, `status`) VALUES
(1, 'SUP-01', 'Organic Green Produce Ltd', 'John Smith', 'orders@organicgreen.com', '+1 800-555-0100', '123 Green Farm Way, CA', 'Fresh Produce', 'Active'),
(2, 'SUP-02', 'Dairy Craft Co.', 'Anna Becker', 'supply@dairycraft.com', '+1 800-555-0200', '456 Milk Valley, NY', 'Dairy & Cold Chain', 'Active'),
(3, 'SUP-03', 'SunRipe Bakery Distribution', 'Mark Miller', 'info@sunripebakery.com', '+1 800-555-0300', '789 Wheat Lane, TX', 'Bakery', 'Active');

-- ----------------------------------------------------------------------------
-- 4. PRODUCTS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sku` VARCHAR(30) NOT NULL UNIQUE,
  `barcode` VARCHAR(50) UNIQUE DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `category_id` INT NOT NULL,
  `supplier_id` INT DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `original_price` DECIMAL(10,2) DEFAULT NULL,
  `discount` DECIMAL(5,2) DEFAULT 0.00,
  `quantity` INT NOT NULL DEFAULT 0,
  `min_threshold` INT NOT NULL DEFAULT 10,
  `unit` VARCHAR(30) DEFAULT '1 item',
  `image` VARCHAR(255) DEFAULT 'default_product.png',
  `rating` DECIMAL(3,2) DEFAULT 5.00,
  `status` ENUM('In Stock', 'Low Stock', 'Out of Stock', 'Expiring Soon') DEFAULT 'In Stock',
  `badge` VARCHAR(40) DEFAULT 'ORGANIC',
  `icon` VARCHAR(10) DEFAULT '🛍️',
  `expiry_date` DATE DEFAULT NULL,
  `is_organic` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`id`, `sku`, `barcode`, `name`, `description`, `category_id`, `supplier_id`, `price`, `original_price`, `discount`, `quantity`, `min_threshold`, `unit`, `image`, `rating`, `status`, `badge`, `icon`, `expiry_date`, `is_organic`) VALUES
(1, 'PRD-9021', '0123456789', 'Farm Fresh Brown Eggs (12pk)', 'Pasture-raised, organic brown eggs rich in Omega-3.', 3, 2, 6.49, 7.99, 1.50, 12, 15, '12 pcs', 'eggs.jpg', 4.90, 'Low Stock', 'LOW STOCK', '🥚', '2026-08-15', 1),
(2, 'PRD-8842', '9876543210', 'Rustic Sourdough Loaf', 'Slow-fermented 36-hour wild yeast sourdough.', 4, 3, 8.00, 9.50, 1.50, 45, 20, '500g', 'sourdough.jpg', 4.80, 'In Stock', 'DAILY BAKED', '🍞', '2026-08-01', 0),
(3, 'PRD-7715', '5566778899', 'Honeycrisp Apples (3lb)', 'Crisp, sweet, and juicy hand-picked organic Honeycrisp apples.', 1, 1, 12.50, 14.00, 1.50, 112, 30, '3 lb bag', 'apples.jpg', 5.00, 'In Stock', 'FARM FRESH', '🍎', '2026-08-30', 1),
(4, 'PRD-4450', '1122334455', 'Cold Pressed Extra Virgin Olive Oil', 'First cold-pressed extra virgin olive oil from Spain.', 5, 1, 24.00, 28.00, 4.00, 28, 10, '750ml', 'olive_oil.jpg', 4.90, 'In Stock', 'ORGANIC', '🫒', '2027-01-15', 1);

-- ----------------------------------------------------------------------------
-- 5. CUSTOMERS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_code` VARCHAR(20) NOT NULL UNIQUE,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `email`, `password_hash`, `phone`, `address`, `status`) VALUES
(1, 'CUST-001', 'Sarah Jenkins', 'sarah.j@example.com', '$2y$10$8v/53T0B3NfO04rVvhVl6uH3b/B3l0yC.yJ7yT/B8/X1.5u.2m56m', '+1 555-0174', '742 Evergreen Terrace, Springfield', 'Active'),
(2, 'CUST-002', 'Elena Ross', 'elena.ross@example.com', '$2y$10$8v/53T0B3NfO04rVvhVl6uH3b/B3l0yC.yJ7yT/B8/X1.5u.2m56m', '+1 555-0192', '104 Ocean View Ave, Miami', 'Active'),
(3, 'CUST-003', 'David Miller', 'david.m@example.com', '$2y$10$8v/53T0B3NfO04rVvhVl6uH3b/B3l0yC.yJ7yT/B8/X1.5u.2m56m', '+1 555-0183', '88 Maple Drive, Seattle', 'Active');

-- ----------------------------------------------------------------------------
-- 6. ORDERS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_number` VARCHAR(30) NOT NULL UNIQUE,
  `customer_id` INT NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `discount` DECIMAL(10,2) DEFAULT 0.00,
  `tax` DECIMAL(10,2) DEFAULT 0.00,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `payment_method` ENUM('Cash', 'UPI', 'Card') DEFAULT 'Cash',
  `payment_status` ENUM('Paid', 'Pending', 'Failed') DEFAULT 'Paid',
  `order_status` ENUM('Pending', 'Completed', 'Cancelled') DEFAULT 'Completed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `subtotal`, `discount`, `tax`, `total_amount`, `payment_method`, `payment_status`, `order_status`) VALUES
(1, 'ORD-9910', 1, 44.99, 5.00, 2.16, 42.15, 'Card', 'Paid', 'Completed'),
(2, 'ORD-9909', 2, 18.50, 0.00, 0.00, 18.50, 'UPI', 'Paid', 'Completed'),
(3, 'ORD-9908', 3, 85.00, 5.00, 4.20, 84.20, 'Card', 'Paid', 'Pending');

-- ----------------------------------------------------------------------------
-- 7. ORDER ITEMS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 3, 2, 12.50, 25.00),
(2, 1, 1, 3, 6.49, 19.47),
(3, 2, 2, 2, 8.00, 16.00);

-- ----------------------------------------------------------------------------
-- 8. INVENTORY TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `inventory` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL UNIQUE,
  `stock_quantity` INT NOT NULL DEFAULT 0,
  `reserved_quantity` INT NOT NULL DEFAULT 0,
  `min_threshold` INT NOT NULL DEFAULT 10,
  `max_threshold` INT NOT NULL DEFAULT 500,
  `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `inventory` (`id`, `product_id`, `stock_quantity`, `reserved_quantity`, `min_threshold`, `max_threshold`) VALUES
(1, 1, 12, 2, 15, 200),
(2, 2, 45, 5, 20, 150),
(3, 3, 112, 10, 30, 300),
(4, 4, 28, 0, 10, 100);

-- ----------------------------------------------------------------------------
-- 9. STOCK HISTORY TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `stock_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `change_type` ENUM('Increase', 'Decrease', 'Adjustment') NOT NULL,
  `quantity` INT NOT NULL,
  `reason` VARCHAR(255) DEFAULT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `admins`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `stock_history` (`id`, `product_id`, `change_type`, `quantity`, `reason`, `created_by`) VALUES
(1, 1, 'Increase', 50, 'Initial supplier batch', 1),
(2, 1, 'Decrease', 3, 'Order ORD-9910 fulfilled', 1),
(3, 3, 'Increase', 120, 'New farm delivery', 1);

-- ----------------------------------------------------------------------------
-- 10. PAYMENTS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `payment_method` ENUM('Cash', 'UPI', 'Card') NOT NULL,
  `payment_status` ENUM('Pending', 'Completed', 'Failed') NOT NULL DEFAULT 'Completed',
  `transaction_id` VARCHAR(100) UNIQUE DEFAULT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `payment_status`, `transaction_id`, `amount`) VALUES
(1, 1, 'Card', 'Completed', 'TXN-887123901', 42.15),
(2, 2, 'UPI', 'Completed', 'UPI-901238472', 18.50),
(3, 3, 'Card', 'Pending', 'TXN-998124512', 84.20);

-- ----------------------------------------------------------------------------
-- 11. SETTINGS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('store_name', 'Artisan Grocery Store'),
('currency_symbol', '$'),
('tax_rate', '5.00'),
('low_stock_threshold', '15'),
('contact_email', 'support@artisangrocer.com');

-- ----------------------------------------------------------------------------
-- 12. ACTIVITY LOGS TABLE
-- ----------------------------------------------------------------------------
CREATE TABLE `activity_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `admin_id` INT DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `activity_logs` (`admin_id`, `action`, `description`, `ip_address`) VALUES
(1, 'System Setup', 'Database initialized and seeded.', '127.0.0.1');
