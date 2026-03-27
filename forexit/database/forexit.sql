-- ============================================================
-- Forexit Trading Platform – Database Schema
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `forexit` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `forexit`;

-- Users table
CREATE TABLE `users` (
  `id`                INT(11)        NOT NULL AUTO_INCREMENT,
  `fullname`          VARCHAR(120)   NOT NULL,
  `email`             VARCHAR(180)   NOT NULL,
  `password_hash`     VARCHAR(255)   NOT NULL,
  `balance`           DECIMAL(18,2)  NOT NULL DEFAULT 0.00,
  `stripe_customer_id` VARCHAR(100)  DEFAULT NULL,
  `avatar`            VARCHAR(255)   DEFAULT NULL,
  `phone`             VARCHAR(30)    DEFAULT NULL,
  `country`           VARCHAR(80)    DEFAULT NULL,
  `is_active`         TINYINT(1)     NOT NULL DEFAULT 1,
  `created_at`        DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Portfolio table
CREATE TABLE `portfolio` (
  `id`            INT(11)        NOT NULL AUTO_INCREMENT,
  `user_id`       INT(11)        NOT NULL,
  `asset_symbol`  VARCHAR(20)    NOT NULL,
  `asset_name`    VARCHAR(100)   NOT NULL DEFAULT '',
  `quantity`      DECIMAL(18,8)  NOT NULL DEFAULT 0.00000000,
  `average_price` DECIMAL(18,4)  NOT NULL DEFAULT 0.0000,
  `created_at`    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_symbol` (`user_id`, `asset_symbol`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Transactions table
CREATE TABLE `transactions` (
  `id`               INT(11)        NOT NULL AUTO_INCREMENT,
  `user_id`          INT(11)        NOT NULL,
  `asset_symbol`     VARCHAR(20)    NOT NULL,
  `asset_name`       VARCHAR(100)   NOT NULL DEFAULT '',
  `transaction_type` ENUM('buy','sell','deposit','withdrawal') NOT NULL,
  `quantity`         DECIMAL(18,8)  DEFAULT NULL,
  `price`            DECIMAL(18,4)  DEFAULT NULL,
  `total_amount`     DECIMAL(18,2)  NOT NULL,
  `note`             VARCHAR(255)   DEFAULT NULL,
  `created_at`       DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Payments table
CREATE TABLE `payments` (
  `id`                 INT(11)       NOT NULL AUTO_INCREMENT,
  `user_id`            INT(11)       NOT NULL,
  `stripe_session_id`  VARCHAR(255)  NOT NULL,
  `stripe_payment_id`  VARCHAR(255)  DEFAULT NULL,
  `amount`             DECIMAL(18,2) NOT NULL,
  `currency`           VARCHAR(10)   NOT NULL DEFAULT 'usd',
  `status`             ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `created_at`         DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`         DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stripe_session_id` (`stripe_session_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Market data cache table
CREATE TABLE `market_data` (
  `id`            INT(11)       NOT NULL AUTO_INCREMENT,
  `asset_symbol`  VARCHAR(20)   NOT NULL,
  `price`         DECIMAL(18,4) NOT NULL,
  `change`        DECIMAL(10,4) DEFAULT NULL,
  `change_pct`    DECIMAL(10,4) DEFAULT NULL,
  `high`          DECIMAL(18,4) DEFAULT NULL,
  `low`           DECIMAL(18,4) DEFAULT NULL,
  `volume`        BIGINT        DEFAULT NULL,
  `market_cap`    BIGINT        DEFAULT NULL,
  `fetched_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asset_symbol` (`asset_symbol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Historical price cache
CREATE TABLE `price_history` (
  `id`           INT(11)       NOT NULL AUTO_INCREMENT,
  `asset_symbol` VARCHAR(20)   NOT NULL,
  `price`        DECIMAL(18,4) NOT NULL,
  `recorded_at`  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_symbol_time` (`asset_symbol`, `recorded_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Newsletter subscribers
CREATE TABLE `newsletter_subscribers` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `email`         VARCHAR(180) NOT NULL,
  `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
  `subscribed_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact messages
CREATE TABLE `contact_messages` (
  `id`           INT(11)       NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(120)  NOT NULL,
  `email`        VARCHAR(180)  NOT NULL,
  `subject`      VARCHAR(255)  DEFAULT NULL,
  `message`      TEXT          NOT NULL,
  `is_read`      TINYINT(1)    NOT NULL DEFAULT 0,
  `submitted_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- CSRF tokens table (optional – or use sessions)
CREATE TABLE `csrf_tokens` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `session_id` VARCHAR(255) NOT NULL,
  `token`      VARCHAR(255) NOT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
