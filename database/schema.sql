-- ============================================================
-- UniMarket - University Student Marketplace
-- Full Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS `unimarket` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `unimarket`;

-- ============================================================
-- UNIVERSITIES
-- ============================================================
CREATE TABLE `universities` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(200) NOT NULL,
    `domain`     VARCHAR(100) NOT NULL COMMENT 'e.g. unilag.edu.ng',
    `city`       VARCHAR(100),
    `country`    VARCHAR(100) DEFAULT 'Nigeria',
    `is_active`  TINYINT(1)  DEFAULT 1,
    `created_at` TIMESTAMP   DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- USERS
-- ============================================================
CREATE TABLE `users` (
    `id`                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`                   VARCHAR(150) NOT NULL,
    `email`                  VARCHAR(191) NOT NULL UNIQUE,
    `password`               VARCHAR(255) NOT NULL,
    `role`                   ENUM('admin','seller','buyer') DEFAULT 'buyer',
    `university_id`          INT UNSIGNED NULL,
    `student_id_document`    VARCHAR(255) NULL COMMENT 'Uploaded file path',
    `verification_status`    ENUM('pending','approved','rejected') DEFAULT 'pending',
    `phone`                  VARCHAR(20) NULL,
    `avatar`                 VARCHAR(255) NULL,
    `is_active`              TINYINT(1) DEFAULT 1,
    `email_verified_at`      TIMESTAMP NULL,
    `remember_token`         VARCHAR(100) NULL,
    `created_at`             TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`             TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE SET NULL,
    INDEX `idx_role` (`role`),
    INDEX `idx_verification` (`verification_status`)
) ENGINE=InnoDB;

-- ============================================================
-- RATE LIMITING (login)
-- ============================================================
CREATE TABLE `login_attempts` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `ip_address` VARCHAR(45) NOT NULL,
    `email`      VARCHAR(191) NOT NULL,
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ip_email` (`ip_address`, `email`)
) ENGINE=InnoDB;

-- ============================================================
-- BUSINESSES
-- ============================================================
CREATE TABLE `businesses` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`       INT UNSIGNED NOT NULL,
    `business_name` VARCHAR(200) NOT NULL,
    `description`   TEXT,
    `category`      VARCHAR(100),
    `logo`          VARCHAR(255) NULL,
    `banner`        VARCHAR(255) NULL,
    `approved`      TINYINT(1) DEFAULT 0,
    `is_featured`   TINYINT(1) DEFAULT 0,
    `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_approved` (`approved`),
    INDEX `idx_category` (`category`)
) ENGINE=InnoDB;

-- ============================================================
-- PRODUCTS
-- ============================================================
CREATE TABLE `products` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `business_id` INT UNSIGNED NOT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `description` TEXT,
    `price`       DECIMAL(12,2) NOT NULL,
    `stock`       INT UNSIGNED DEFAULT 0,
    `images`      JSON NULL COMMENT 'Array of image paths',
    `category`    VARCHAR(100),
    `is_active`   TINYINT(1) DEFAULT 1,
    `is_featured` TINYINT(1) DEFAULT 0,
    `views`       INT UNSIGNED DEFAULT 0,
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
    INDEX `idx_category` (`category`),
    INDEX `idx_active`   (`is_active`),
    FULLTEXT INDEX `ft_search` (`title`, `description`)
) ENGINE=InnoDB;

-- ============================================================
-- ORDERS
-- ============================================================
CREATE TABLE `orders` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `buyer_id`        INT UNSIGNED NOT NULL,
    `seller_id`       INT UNSIGNED NOT NULL,
    `total_amount`    DECIMAL(12,2) NOT NULL,
    `commission`      DECIMAL(12,2) DEFAULT 0.00,
    `status`          ENUM('pending','paid','in_progress','delivered','disputed','refunded','cancelled') DEFAULT 'pending',
    `delivery_option` ENUM('seller','app') DEFAULT 'seller',
    `delivery_address` TEXT NULL,
    `delivery_lat`    DECIMAL(10,7) NULL COMMENT 'Latitude from Google Maps picker',
    `delivery_lng`    DECIMAL(10,7) NULL COMMENT 'Longitude from Google Maps picker',
    `delivery_fee`    DECIMAL(10,2) DEFAULT 0.00,
    `escrow_status`   ENUM('none','held','released','frozen','refunded') DEFAULT 'none',
    `notes`           TEXT NULL,
    `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`buyer_id`)  REFERENCES `users`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_buyer`  (`buyer_id`),
    INDEX `idx_seller` (`seller_id`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB;

-- ============================================================
-- ORDER ITEMS
-- ============================================================
CREATE TABLE `order_items` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`   INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity`   INT UNSIGNED NOT NULL DEFAULT 1,
    `price`      DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- PAYMENTS
-- ============================================================
CREATE TABLE `payments` (
    `id`                    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`              INT UNSIGNED NOT NULL,
    `transaction_reference` VARCHAR(255) NOT NULL UNIQUE,
    `payment_provider`      ENUM('stripe','paystack','manual') NOT NULL,
    `amount`                DECIMAL(12,2) NOT NULL,
    `currency`              VARCHAR(10) DEFAULT 'NGN',
    `status`                ENUM('pending','success','failed','refunded') DEFAULT 'pending',
    `provider_response`     JSON NULL,
    `paid_at`               TIMESTAMP NULL,
    `created_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT,
    INDEX `idx_order`    (`order_id`),
    INDEX `idx_ref`      (`transaction_reference`)
) ENGINE=InnoDB;

-- ============================================================
-- SELLER WALLETS
-- ============================================================
CREATE TABLE `wallets` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`         INT UNSIGNED NOT NULL UNIQUE,
    `balance`         DECIMAL(12,2) DEFAULT 0.00,
    `pending_balance` DECIMAL(12,2) DEFAULT 0.00,
    `total_earned`    DECIMAL(12,2) DEFAULT 0.00,
    `updated_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- WALLET TRANSACTIONS
-- ============================================================
CREATE TABLE `wallet_transactions` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `wallet_id`   INT UNSIGNED NOT NULL,
    `order_id`    INT UNSIGNED NULL,
    `type`        ENUM('credit','debit','hold','release','refund') NOT NULL,
    `amount`      DECIMAL(12,2) NOT NULL,
    `description` VARCHAR(255),
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`wallet_id`) REFERENCES `wallets`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`order_id`)  REFERENCES `orders`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- DISPUTES
-- ============================================================
CREATE TABLE `disputes` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`        INT UNSIGNED NOT NULL UNIQUE,
    `raised_by`       INT UNSIGNED NOT NULL,
    `reason`          TEXT NOT NULL,
    `evidence_files`  JSON NULL,
    `status`          ENUM('open','under_review','resolved_seller','resolved_buyer','closed') DEFAULT 'open',
    `resolution_note` TEXT NULL,
    `resolved_by`     INT UNSIGNED NULL,
    `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`)    REFERENCES `orders`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`raised_by`)   REFERENCES `users`(`id`)  ON DELETE RESTRICT,
    FOREIGN KEY (`resolved_by`) REFERENCES `users`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- REVIEWS
-- ============================================================
CREATE TABLE `reviews` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `buyer_id`   INT UNSIGNED NOT NULL,
    `order_id`   INT UNSIGNED NOT NULL,
    `rating`     TINYINT UNSIGNED NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `comment`    TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`buyer_id`)   REFERENCES `users`(`id`)    ON DELETE CASCADE,
    FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
    UNIQUE KEY `uq_review` (`product_id`, `buyer_id`, `order_id`)
) ENGINE=InnoDB;

-- ============================================================
-- CHATS
-- ============================================================
CREATE TABLE `chats` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `sender_id`   INT UNSIGNED NOT NULL,
    `receiver_id` INT UNSIGNED NOT NULL,
    `order_id`    INT UNSIGNED NULL,
    `message`     TEXT NOT NULL,
    `is_read`     TINYINT(1) DEFAULT 0,
    `timestamp`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`sender_id`)   REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`receiver_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`order_id`)    REFERENCES `orders`(`id`) ON DELETE SET NULL,
    INDEX `idx_conversation` (`sender_id`, `receiver_id`),
    INDEX `idx_timestamp`    (`timestamp`)
) ENGINE=InnoDB;

-- ============================================================
-- DELIVERY TRACKING
-- ============================================================
CREATE TABLE `deliveries` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id`          INT UNSIGNED NOT NULL UNIQUE,
    `agent_id`          INT UNSIGNED NULL,
    `status`            ENUM('assigned','picked_up','in_transit','delivered') DEFAULT 'assigned',
    `current_lat`       DECIMAL(10,8) NULL,
    `current_lng`       DECIMAL(11,8) NULL,
    `pickup_address`    TEXT,
    `delivery_address`  TEXT,
    `estimated_arrival` TIMESTAMP NULL,
    `delivered_at`      TIMESTAMP NULL,
    `updated_at`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`agent_id`) REFERENCES `users`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- CART
-- ============================================================
CREATE TABLE `cart_items` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity`   INT UNSIGNED NOT NULL DEFAULT 1,
    `added_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)    ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_cart` (`user_id`, `product_id`)
) ENGINE=InnoDB;

-- ============================================================
-- NOTIFICATIONS
-- ============================================================
CREATE TABLE `notifications` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `type`       VARCHAR(100) NOT NULL,
    `title`      VARCHAR(255) NOT NULL,
    `message`    TEXT NOT NULL,
    `data`       JSON NULL,
    `is_read`    TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_read` (`user_id`, `is_read`)
) ENGINE=InnoDB;

-- ============================================================
-- CSRF TOKENS
-- ============================================================
CREATE TABLE `csrf_tokens` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `token`      VARCHAR(64) NOT NULL UNIQUE,
    `session_id` VARCHAR(191) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB;

-- ============================================================
-- SEED: Default Admin
-- ============================================================
INSERT INTO `users` (`name`, `email`, `password`, `role`, `verification_status`, `is_active`)
VALUES ('Super Admin', 'admin@unimarket.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin', 'approved', 1);
-- Default password: "password" (bcrypt)

-- ============================================================
-- SEED: Sample University
-- ============================================================
INSERT INTO `universities` (`name`, `domain`, `city`, `country`)
VALUES
    ('University of Lagos', 'unilag.edu.ng', 'Lagos', 'Nigeria'),
    ('University of Ibadan', 'ui.edu.ng', 'Ibadan', 'Nigeria'),
    ('Obafemi Awolowo University', 'oauife.edu.ng', 'Ile-Ife', 'Nigeria');
