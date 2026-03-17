-- =====================================================
-- Textile & Mobile Shop ERP System
-- Complete Database Schema
-- =====================================================

SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------
-- Companies & Configuration
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `companies` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(200) NOT NULL,
    `business_type` ENUM('textile','mobile','hybrid') NOT NULL DEFAULT 'hybrid',
    `country_id` INT UNSIGNED NULL,
    `default_currency` VARCHAR(10) DEFAULT 'INR',
    `tax_profile` VARCHAR(50) DEFAULT 'india_gst',
    `address` TEXT,
    `phone` VARCHAR(30),
    `email` VARCHAR(150),
    `website` VARCHAR(200),
    `logo` VARCHAR(255),
    `gst_number` VARCHAR(30),
    `pan_number` VARCHAR(20),
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `branches` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `code` VARCHAR(20),
    `address` TEXT,
    `phone` VARCHAR(30),
    `email` VARCHAR(150),
    `is_warehouse` TINYINT(1) DEFAULT 0,
    `country_id` INT UNSIGNED NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `countries` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `code` VARCHAR(5) NOT NULL,
    `currency_code` VARCHAR(10) NOT NULL,
    `currency_symbol` VARCHAR(10),
    `tax_type` VARCHAR(30) DEFAULT 'VAT',
    `phone_code` VARCHAR(10),
    `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `currencies` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(10) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `symbol` VARCHAR(10),
    `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `exchange_rates` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `from_currency` VARCHAR(10) NOT NULL,
    `to_currency` VARCHAR(10) NOT NULL,
    `rate` DECIMAL(15,6) NOT NULL,
    `effective_date` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tax_profiles` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `country_id` INT UNSIGNED NULL,
    `name` VARCHAR(100) NOT NULL,
    `tax_type` VARCHAR(30) NOT NULL COMMENT 'GST, VAT, Sales Tax',
    `rate` DECIMAL(5,2) NOT NULL,
    `is_compound` TINYINT(1) DEFAULT 0,
    `components` JSON NULL COMMENT 'e.g. {cgst:9, sgst:9} for India GST',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Users & Roles
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NULL,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30),
    `role` ENUM('admin','manager','cashier','accountant','store_manager','hr') NOT NULL DEFAULT 'cashier',
    `avatar` VARCHAR(255),
    `is_active` TINYINT(1) DEFAULT 1,
    `last_login` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_email` (`email`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user_permissions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `can_view` TINYINT(1) DEFAULT 0,
    `can_create` TINYINT(1) DEFAULT 0,
    `can_edit` TINYINT(1) DEFAULT 0,
    `can_delete` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Master Setup
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `parent_id` INT UNSIGNED NULL,
    `type` ENUM('textile','mobile','accessory','general') NOT NULL DEFAULT 'general',
    `description` TEXT,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `brands` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `type` ENUM('textile','mobile','both') DEFAULT 'both',
    `logo` VARCHAR(255),
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `units` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `short_name` VARCHAR(10) NOT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Products & Variants
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `product_code` VARCHAR(50) NOT NULL,
    `barcode` VARCHAR(50),
    `name` VARCHAR(200) NOT NULL,
    `category_id` INT UNSIGNED NULL,
    `brand_id` INT UNSIGNED NULL,
    `unit_id` INT UNSIGNED NULL,
    `type` ENUM('textile','mobile','accessory','service') NOT NULL DEFAULT 'textile',
    `description` TEXT,
    `purchase_price` DECIMAL(12,2) DEFAULT 0.00,
    `selling_price` DECIMAL(12,2) DEFAULT 0.00,
    `mrp` DECIMAL(12,2) DEFAULT 0.00,
    `wholesale_price` DECIMAL(12,2) DEFAULT 0.00,
    `tax_profile_id` INT UNSIGNED NULL,
    `tax_rate` DECIMAL(5,2) DEFAULT 0.00,
    `hsn_code` VARCHAR(20),
    `has_variants` TINYINT(1) DEFAULT 0,
    `has_imei` TINYINT(1) DEFAULT 0,
    `warranty_months` INT DEFAULT 0,
    `min_stock` INT DEFAULT 0,
    `max_stock` INT DEFAULT 0,
    `stock` DECIMAL(12,2) DEFAULT 0.00,
    `image` VARCHAR(255),
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`unit_id`) REFERENCES `units`(`id`) ON DELETE SET NULL,
    INDEX `idx_barcode` (`barcode`),
    INDEX `idx_product_code` (`product_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `product_variants` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `sku` VARCHAR(80),
    `barcode` VARCHAR(50),
    `size` VARCHAR(20),
    `color` VARCHAR(50),
    `storage` VARCHAR(20) COMMENT 'For mobile: 64GB, 128GB etc.',
    `pattern` VARCHAR(50) COMMENT 'For textile: design pattern',
    `fabric_type` VARCHAR(50),
    `additional_price` DECIMAL(12,2) DEFAULT 0.00,
    `purchase_price` DECIMAL(12,2) DEFAULT 0.00,
    `selling_price` DECIMAL(12,2) DEFAULT 0.00,
    `mrp` DECIMAL(12,2) DEFAULT 0.00,
    `stock` DECIMAL(12,2) DEFAULT 0.00,
    `image` VARCHAR(255),
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_variant_barcode` (`barcode`),
    INDEX `idx_variant_sku` (`sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Barcode & IMEI
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `barcode_labels` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `barcode` VARCHAR(50) NOT NULL,
    `barcode_type` ENUM('EAN13','CODE128','QR') DEFAULT 'EAN13',
    `quantity` INT DEFAULT 1,
    `printed` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `imei_registry` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `imei_1` VARCHAR(20) NOT NULL,
    `imei_2` VARCHAR(20),
    `serial_number` VARCHAR(50),
    `branch_id` INT UNSIGNED NULL,
    `status` ENUM('in_stock','sold','returned','damaged','transferred') DEFAULT 'in_stock',
    `purchase_id` INT UNSIGNED NULL,
    `sale_id` INT UNSIGNED NULL,
    `warranty_start` DATE NULL,
    `warranty_end` DATE NULL,
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    UNIQUE KEY `unique_imei1` (`imei_1`),
    INDEX `idx_imei_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `warranties` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `imei_id` INT UNSIGNED NOT NULL,
    `customer_id` INT UNSIGNED NULL,
    `sale_id` INT UNSIGNED NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `warranty_type` VARCHAR(50) DEFAULT 'manufacturer',
    `status` ENUM('active','expired','claimed','void') DEFAULT 'active',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`imei_id`) REFERENCES `imei_registry`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Customers
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `customers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150),
    `phone` VARCHAR(30),
    `whatsapp` VARCHAR(30),
    `address` TEXT,
    `city` VARCHAR(100),
    `state` VARCHAR(100),
    `pincode` VARCHAR(15),
    `gst_number` VARCHAR(30),
    `credit_limit` DECIMAL(12,2) DEFAULT 0.00,
    `outstanding` DECIMAL(12,2) DEFAULT 0.00,
    `loyalty_points` INT DEFAULT 0,
    `customer_type` ENUM('retail','wholesale','both') DEFAULT 'retail',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Suppliers
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `suppliers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `contact_person` VARCHAR(100),
    `email` VARCHAR(150),
    `phone` VARCHAR(30),
    `address` TEXT,
    `city` VARCHAR(100),
    `state` VARCHAR(100),
    `gst_number` VARCHAR(30),
    `bank_name` VARCHAR(100),
    `bank_account` VARCHAR(50),
    `bank_ifsc` VARCHAR(20),
    `outstanding` DECIMAL(12,2) DEFAULT 0.00,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Purchase Module
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `purchases` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NULL,
    `supplier_id` INT UNSIGNED NOT NULL,
    `purchase_number` VARCHAR(50) NOT NULL,
    `purchase_date` DATE NOT NULL,
    `reference_number` VARCHAR(50),
    `status` ENUM('draft','ordered','received','partial','cancelled') DEFAULT 'draft',
    `subtotal` DECIMAL(14,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(12,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
    `shipping_cost` DECIMAL(12,2) DEFAULT 0.00,
    `total` DECIMAL(14,2) DEFAULT 0.00,
    `paid_amount` DECIMAL(14,2) DEFAULT 0.00,
    `payment_status` ENUM('unpaid','partial','paid') DEFAULT 'unpaid',
    `notes` TEXT,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_purchase_number` (`purchase_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `purchase_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `purchase_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `quantity` DECIMAL(12,2) NOT NULL,
    `received_qty` DECIMAL(12,2) DEFAULT 0.00,
    `unit_price` DECIMAL(12,2) NOT NULL,
    `tax_rate` DECIMAL(5,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(12,2) DEFAULT 0.00,
    `discount` DECIMAL(12,2) DEFAULT 0.00,
    `total` DECIMAL(14,2) NOT NULL,
    `batch_number` VARCHAR(50),
    FOREIGN KEY (`purchase_id`) REFERENCES `purchases`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Sales Module
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sales` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NULL,
    `customer_id` INT UNSIGNED NULL,
    `invoice_number` VARCHAR(50) NOT NULL,
    `sale_date` DATE NOT NULL,
    `sale_type` ENUM('retail','wholesale') NOT NULL DEFAULT 'retail',
    `status` ENUM('draft','completed','cancelled','returned') DEFAULT 'completed',
    `subtotal` DECIMAL(14,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(12,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
    `total` DECIMAL(14,2) DEFAULT 0.00,
    `paid_amount` DECIMAL(14,2) DEFAULT 0.00,
    `payment_method` ENUM('cash','card','upi','credit','mixed') DEFAULT 'cash',
    `payment_status` ENUM('unpaid','partial','paid') DEFAULT 'paid',
    `notes` TEXT,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_invoice` (`invoice_number`),
    INDEX `idx_sale_date` (`sale_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sale_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `sale_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `imei_id` INT UNSIGNED NULL,
    `quantity` DECIMAL(12,2) NOT NULL,
    `unit_price` DECIMAL(12,2) NOT NULL,
    `tax_rate` DECIMAL(5,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(12,2) DEFAULT 0.00,
    `discount` DECIMAL(12,2) DEFAULT 0.00,
    `total` DECIMAL(14,2) NOT NULL,
    FOREIGN KEY (`sale_id`) REFERENCES `sales`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`imei_id`) REFERENCES `imei_registry`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Returns
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `returns` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `return_type` ENUM('sales_return','purchase_return') NOT NULL,
    `reference_id` INT UNSIGNED NOT NULL COMMENT 'sale_id or purchase_id',
    `return_number` VARCHAR(50) NOT NULL,
    `return_date` DATE NOT NULL,
    `reason` TEXT,
    `subtotal` DECIMAL(14,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(12,2) DEFAULT 0.00,
    `total` DECIMAL(14,2) DEFAULT 0.00,
    `status` ENUM('pending','approved','completed','rejected') DEFAULT 'pending',
    `is_exchange` TINYINT(1) DEFAULT 0,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `return_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `return_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `imei_id` INT UNSIGNED NULL,
    `quantity` DECIMAL(12,2) NOT NULL,
    `unit_price` DECIMAL(12,2) NOT NULL,
    `total` DECIMAL(14,2) NOT NULL,
    FOREIGN KEY (`return_id`) REFERENCES `returns`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Accounts & Finance (Double Entry)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `account_groups` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `parent_id` INT UNSIGNED NULL,
    `nature` ENUM('asset','liability','income','expense','equity') NOT NULL,
    `is_system` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ledger_accounts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `account_group_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `code` VARCHAR(20),
    `opening_balance` DECIMAL(14,2) DEFAULT 0.00,
    `current_balance` DECIMAL(14,2) DEFAULT 0.00,
    `balance_type` ENUM('debit','credit') DEFAULT 'debit',
    `is_system` TINYINT(1) DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`account_group_id`) REFERENCES `account_groups`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `journal_entries` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `voucher_number` VARCHAR(50) NOT NULL,
    `voucher_type` ENUM('journal','sales','purchase','receipt','payment','contra') NOT NULL,
    `voucher_date` DATE NOT NULL,
    `narration` TEXT,
    `reference_type` VARCHAR(50) COMMENT 'sale, purchase, receipt, payment',
    `reference_id` INT UNSIGNED NULL,
    `is_posted` TINYINT(1) DEFAULT 1,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    INDEX `idx_voucher` (`voucher_number`),
    INDEX `idx_voucher_date` (`voucher_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `journal_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `journal_id` INT UNSIGNED NOT NULL,
    `ledger_id` INT UNSIGNED NOT NULL,
    `debit` DECIMAL(14,2) DEFAULT 0.00,
    `credit` DECIMAL(14,2) DEFAULT 0.00,
    `narration` VARCHAR(255),
    FOREIGN KEY (`journal_id`) REFERENCES `journal_entries`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`ledger_id`) REFERENCES `ledger_accounts`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Receipts & Payments
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `receipts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `receipt_number` VARCHAR(50) NOT NULL,
    `receipt_date` DATE NOT NULL,
    `receipt_type` ENUM('customer_payment','advance','other') DEFAULT 'customer_payment',
    `customer_id` INT UNSIGNED NULL,
    `amount` DECIMAL(14,2) NOT NULL,
    `payment_method` ENUM('cash','card','upi','bank_transfer','cheque') DEFAULT 'cash',
    `reference_number` VARCHAR(50),
    `notes` TEXT,
    `journal_id` INT UNSIGNED NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`journal_id`) REFERENCES `journal_entries`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `payment_number` VARCHAR(50) NOT NULL,
    `payment_date` DATE NOT NULL,
    `payment_type` ENUM('supplier_payment','expense','salary','other') DEFAULT 'supplier_payment',
    `supplier_id` INT UNSIGNED NULL,
    `amount` DECIMAL(14,2) NOT NULL,
    `payment_method` ENUM('cash','card','upi','bank_transfer','cheque') DEFAULT 'cash',
    `reference_number` VARCHAR(50),
    `notes` TEXT,
    `journal_id` INT UNSIGNED NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`journal_id`) REFERENCES `journal_entries`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Offers & Discounts
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `offers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `offer_type` ENUM('percentage','flat','bogo','combo','bundle') NOT NULL,
    `discount_value` DECIMAL(12,2) DEFAULT 0.00,
    `min_purchase` DECIMAL(12,2) DEFAULT 0.00,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `applicable_to` ENUM('all','category','product','brand') DEFAULT 'all',
    `applicable_id` INT UNSIGNED NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Stock Transfers
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `stock_transfers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `transfer_number` VARCHAR(50) NOT NULL,
    `from_branch_id` INT UNSIGNED NOT NULL,
    `to_branch_id` INT UNSIGNED NOT NULL,
    `transfer_date` DATE NOT NULL,
    `status` ENUM('draft','in_transit','received','cancelled') DEFAULT 'draft',
    `notes` TEXT,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`from_branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`to_branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `stock_transfer_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transfer_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `imei_id` INT UNSIGNED NULL,
    `quantity` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`transfer_id`) REFERENCES `stock_transfers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `stock_adjustments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NULL,
    `adjustment_number` VARCHAR(50) NOT NULL,
    `adjustment_date` DATE NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `adjustment_type` ENUM('addition','subtraction') NOT NULL,
    `quantity` DECIMAL(12,2) NOT NULL,
    `reason` TEXT,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- HRM Module
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `employees` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NULL,
    `user_id` INT UNSIGNED NULL,
    `employee_code` VARCHAR(20) NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150),
    `phone` VARCHAR(30),
    `address` TEXT,
    `date_of_birth` DATE,
    `date_of_joining` DATE NOT NULL,
    `designation` VARCHAR(100),
    `department` VARCHAR(100),
    `basic_salary` DECIMAL(12,2) DEFAULT 0.00,
    `bank_name` VARCHAR(100),
    `bank_account` VARCHAR(50),
    `bank_ifsc` VARCHAR(20),
    `pan_number` VARCHAR(20),
    `aadhar_number` VARCHAR(20),
    `emergency_contact` VARCHAR(30),
    `status` ENUM('active','resigned','terminated') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `attendance` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `date` DATE NOT NULL,
    `check_in` TIME,
    `check_out` TIME,
    `status` ENUM('present','absent','half_day','leave','holiday') NOT NULL DEFAULT 'present',
    `notes` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_attendance` (`employee_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `leaves` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `leave_type` ENUM('casual','sick','earned','unpaid') NOT NULL,
    `from_date` DATE NOT NULL,
    `to_date` DATE NOT NULL,
    `days` INT NOT NULL,
    `reason` TEXT,
    `status` ENUM('pending','approved','rejected') DEFAULT 'pending',
    `approved_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `payroll` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `employee_id` INT UNSIGNED NOT NULL,
    `month` INT NOT NULL,
    `year` INT NOT NULL,
    `working_days` INT DEFAULT 0,
    `present_days` INT DEFAULT 0,
    `basic_salary` DECIMAL(12,2) DEFAULT 0.00,
    `hra` DECIMAL(12,2) DEFAULT 0.00,
    `allowances` DECIMAL(12,2) DEFAULT 0.00,
    `overtime` DECIMAL(12,2) DEFAULT 0.00,
    `gross_salary` DECIMAL(12,2) DEFAULT 0.00,
    `pf_deduction` DECIMAL(12,2) DEFAULT 0.00,
    `esi_deduction` DECIMAL(12,2) DEFAULT 0.00,
    `tax_deduction` DECIMAL(12,2) DEFAULT 0.00,
    `other_deduction` DECIMAL(12,2) DEFAULT 0.00,
    `net_salary` DECIMAL(12,2) DEFAULT 0.00,
    `status` ENUM('draft','processed','paid') DEFAULT 'draft',
    `paid_date` DATE NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_payroll` (`employee_id`, `month`, `year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Branch Stock (for multi-branch inventory)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `branch_stock` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `branch_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `variant_id` INT UNSIGNED NULL,
    `stock` DECIMAL(12,2) DEFAULT 0.00,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_branch_stock` (`branch_id`, `product_id`, `variant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Activity Log
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_log` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NULL,
    `module` VARCHAR(50),
    `action` VARCHAR(50),
    `description` TEXT,
    `reference_type` VARCHAR(50),
    `reference_id` INT UNSIGNED NULL,
    `ip_address` VARCHAR(45),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    INDEX `idx_activity_date` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Settings
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT UNSIGNED NOT NULL,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT,
    `setting_group` VARCHAR(50) DEFAULT 'general',
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_setting` (`company_id`, `setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
