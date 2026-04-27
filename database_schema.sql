-- Casino Site Database Schema
-- Generated from code analysis
-- Created: April 24, 2026

CREATE DATABASE IF NOT EXISTS `casino`;
USE `casino`;

-- ============================================
-- CONFIGURATION TABLES
-- ============================================

CREATE TABLE `info` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL DEFAULT 'Casino',
  `url` VARCHAR(255) NOT NULL DEFAULT 'http://localhost',
  `port` INT NOT NULL DEFAULT 2053,
  `description` TEXT,
  `keywords` VARCHAR(255),
  `metadesc` VARCHAR(255),
  `lang` VARCHAR(10) DEFAULT 'en',
  `referralcomission` DECIMAL(5,2) DEFAULT 10.00,
  `afcomdeposit` DECIMAL(5,2) DEFAULT 5.00,
  `afcombet` DECIMAL(5,2) DEFAULT 2.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `apis` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `key` VARCHAR(255),
  `secret` VARCHAR(255),
  `url` VARCHAR(255),
  `status` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `name_idx` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- USER MANAGEMENT TABLES
-- ============================================

CREATE TABLE `users` (
  `userid` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255),
  `avatar` VARCHAR(255),
  `steamid` VARCHAR(100),
  `verified` INT DEFAULT 0,
  `initialized` INT DEFAULT 0,
  `balance` DECIMAL(18,8) DEFAULT 0,
  `xp` BIGINT DEFAULT 0,
  `rank` INT DEFAULT 0,
  `time_create` BIGINT NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `email_unique` (`email`),
  UNIQUE KEY `username_unique` (`username`),
  INDEX `steamid_idx` (`steamid`),
  INDEX `time_create_idx` (`time_create`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_logins` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `type` VARCHAR(50),
  `ip` VARCHAR(45),
  `device` TEXT,
  `location` VARCHAR(255),
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_sessions` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `session` VARCHAR(255) NOT NULL UNIQUE,
  `expire` BIGINT NOT NULL,
  `created` BIGINT NOT NULL,
  `removed` INT DEFAULT 0,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `session_idx` (`session`),
  INDEX `expire_idx` (`expire`),
  INDEX `removed_idx` (`removed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_binds` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `bind` VARCHAR(100),
  `bindid` VARCHAR(255),
  `created` BIGINT NOT NULL,
  `removed` INT DEFAULT 0,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `bind_idx` (`bind`),
  INDEX `removed_idx` (`removed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_changes` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `change` VARCHAR(100),
  `value` VARCHAR(255),
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_restrictions` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `restriction` VARCHAR(100),
  `reason` TEXT,
  `byuserid` BIGINT,
  `expire` BIGINT DEFAULT -1,
  `removed` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `removed_idx` (`removed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TRANSACTIONS & FINANCIAL TABLES
-- ============================================

CREATE TABLE `users_transactions` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `service` VARCHAR(100),
  `amount` DECIMAL(18,8),
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `service_idx` (`service`),
  INDEX `time_idx` (`time`),
  INDEX `amount_idx` (`amount`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_trades` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `type` VARCHAR(50),
  `amount` DECIMAL(18,8),
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `type_idx` (`type`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_transfers` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `from_userid` BIGINT NOT NULL,
  `to_userid` BIGINT NOT NULL,
  `amount` DECIMAL(18,8),
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`from_userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  FOREIGN KEY (`to_userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `from_idx` (`from_userid`),
  INDEX `to_idx` (`to_userid`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `transaction` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user` BIGINT,
  `service` VARCHAR(100),
  `title` VARCHAR(255),
  `amount` DECIMAL(18,8),
  `status` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `user_idx` (`user`),
  INDEX `status_idx` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `withdraws` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `amount` DECIMAL(18,8),
  `address` VARCHAR(255),
  `method` VARCHAR(50),
  `status` INT DEFAULT 0,
  `txnid` VARCHAR(255),
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `status_idx` (`status`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `crypto_transactions` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `type` VARCHAR(50),
  `txnid` VARCHAR(255),
  `address` VARCHAR(255),
  `currency` VARCHAR(50),
  `amount` DECIMAL(18,8),
  `value` DECIMAL(18,8),
  `exchange` DECIMAL(18,8),
  `fee` DECIMAL(18,8),
  `xp` BIGINT DEFAULT 0,
  `name` VARCHAR(255),
  `avatar` VARCHAR(255),
  `status` INT DEFAULT 0,
  `inspected` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `type_idx` (`type`),
  INDEX `status_idx` (`status`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SUPPORT TABLES
-- ============================================

CREATE TABLE `support_tickets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255),
  `departament` VARCHAR(100),
  `from_userid` BIGINT,
  `from_name` VARCHAR(255),
  `to_userid` BIGINT DEFAULT 0,
  `to_name` VARCHAR(255),
  `closed` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`from_userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `from_idx` (`from_userid`),
  INDEX `closed_idx` (`closed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `support_messages` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `support_id` BIGINT NOT NULL,
  `message` LONGTEXT,
  `userid` BIGINT,
  `name` VARCHAR(255),
  `avatar` VARCHAR(255),
  `response` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`support_id`) REFERENCES `support_tickets`(`id`) ON DELETE CASCADE,
  INDEX `support_id_idx` (`support_id`),
  INDEX `userid_idx` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- REWARDS & REFERRALS TABLES
-- ============================================

CREATE TABLE `link_keys` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `type` VARCHAR(50),
  `key` VARCHAR(255) NOT NULL UNIQUE,
  `used` INT DEFAULT 0,
  `removed` INT DEFAULT 0,
  `expire` BIGINT DEFAULT -1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `key_idx` (`key`),
  INDEX `used_idx` (`used`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `referral_codes` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `code` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `code_idx` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `referral_uses` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `referral` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `referral_idx` (`referral`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `referral_deposited` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `referral` VARCHAR(100),
  `amount` DECIMAL(18,8),
  `commission` DECIMAL(18,8),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `userid_idx` (`userid`),
  INDEX `referral_idx` (`referral`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `referral_wagered` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `referral` VARCHAR(100),
  `amount` DECIMAL(18,8),
  `commission` DECIMAL(18,8),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `userid_idx` (`userid`),
  INDEX `referral_idx` (`referral`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users_rewards` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `reward` VARCHAR(100),
  `amount` DECIMAL(18,8),
  `claimed` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `reward_idx` (`reward`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- GAME TABLES
-- ============================================

CREATE TABLE `slots_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `game` VARCHAR(100),
  `amount` DECIMAL(18,8),
  `xp` BIGINT DEFAULT 0,
  `time` BIGINT NOT NULL,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `time_idx` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `coinflip_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `percentage` DECIMAL(5,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `coinflip_games` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `percentage` DECIMAL(5,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `crash_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `name` VARCHAR(255),
  `avatar` VARCHAR(255),
  `xp` BIGINT DEFAULT 0,
  `amount` DECIMAL(18,8),
  `game_id` BIGINT,
  `auto_cashout` DECIMAL(10,2) DEFAULT 0,
  `cashedout` INT DEFAULT 0,
  `point_cashedout` DECIMAL(10,2) DEFAULT 0,
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `point` DECIMAL(10,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `game_id_idx` (`game_id`),
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `crash_rolls` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `point` DECIMAL(10,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dice_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `roll` INT,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roulette_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `name` VARCHAR(255),
  `avatar` VARCHAR(255),
  `xp` BIGINT DEFAULT 0,
  `amount` DECIMAL(18,8),
  `color` VARCHAR(20),
  `game_id` BIGINT,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `game_id_idx` (`game_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roulette_rolls` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `roll` INT,
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jackpot_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `name` VARCHAR(255),
  `avatar` VARCHAR(255),
  `xp` BIGINT DEFAULT 0,
  `amount` DECIMAL(18,8),
  `ticket_min` BIGINT DEFAULT 0,
  `ticket_max` BIGINT DEFAULT 0,
  `gameid` BIGINT,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `gameid_idx` (`gameid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jackpot_history` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `percentage` DECIMAL(5,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `minesweeper_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `value` DECIMAL(10,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `plinko_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `value` DECIMAL(10,2),
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tower_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `value` DECIMAL(10,2),
  `ended` INT DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `ended_idx` (`ended`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `unbox_opens` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `hash` VARCHAR(255),
  `secret` VARCHAR(255),
  `percentage` DECIMAL(5,2),
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `matches_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `amount` DECIMAL(18,8),
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `live_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT,
  `game` VARCHAR(100),
  `amount` DECIMAL(18,8),
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `game_idx` (`game`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `rain_history` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `amount` DECIMAL(18,8) DEFAULT 0,
  `time_roll` BIGINT NOT NULL,
  `time_create` BIGINT NOT NULL,
  `ended` INT DEFAULT 0,
  INDEX `ended_idx` (`ended`),
  INDEX `time_roll_idx` (`time_roll`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `rain_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `level` INT DEFAULT 1,
  `tickets` VARCHAR(64),
  `id_rain` BIGINT NOT NULL,
  `winning` DECIMAL(18,8) DEFAULT 0,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `id_rain_idx` (`id_rain`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `rain_tips` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `amount` DECIMAL(18,8) NOT NULL,
  `id_rain` BIGINT NOT NULL,
  `time` BIGINT NOT NULL,
  INDEX `userid_idx` (`userid`),
  INDEX `id_rain_idx` (`id_rain`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SECURITY & MISC TABLES
-- ============================================

CREATE TABLE `bannedip` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `ip` VARCHAR(45) NOT NULL UNIQUE,
  `reason` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `ip_idx` (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `currencies` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `short` VARCHAR(10) NOT NULL UNIQUE,
  `name` VARCHAR(100),
  `symbol` VARCHAR(10),
  `address` VARCHAR(255),
  `decimals` INT DEFAULT 8,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `short_idx` (`short`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `custom_tokens` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `short` VARCHAR(10) NOT NULL UNIQUE,
  `name` VARCHAR(100),
  `address` VARCHAR(255),
  `decimals` INT DEFAULT 18,
  `network` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `short_idx` (`short`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `crypto_addresses` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `currency` VARCHAR(50),
  `address` VARCHAR(255) NOT NULL,
  `verified` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`userid`) REFERENCES `users`(`userid`) ON DELETE CASCADE,
  INDEX `userid_idx` (`userid`),
  INDEX `currency_idx` (`currency`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT INITIAL DATA
-- ============================================

-- Insert default site configuration
INSERT INTO `info` (`name`, `url`, `port`, `description`, `keywords`, `lang`) 
VALUES ('MortalSoft Casino', 'http://localhost', 2053, 'Free Casino Site with Integrated Slot API', 'casino, slots, games', 'en');

-- Insert default API entries
INSERT INTO `apis` (`name`, `key`, `url`) VALUES 
('mortalsoft', 'demo_key', 'https://api.mortalsoft.online'),
('stripe', 'sk_test_', 'https://api.stripe.com'),
('paymentwall', 'test_key', 'https://api.paymentwall.com'),
('nowpayments', 'test_key', 'https://api.nowpayments.io'),
('openpix', 'test_key', 'https://api.openpix.com.br');

-- Insert sample currencies
INSERT INTO `currencies` (`short`, `name`, `symbol`) VALUES 
('BTC', 'Bitcoin', '₿'),
('ETH', 'Ethereum', 'Ξ'),
('USDT', 'Tether', '₮'),
('BNB', 'Binance Coin', '◆'),
('SOL', 'Solana', '◎');

-- Create indexes for performance
CREATE INDEX `idx_users_balance` ON `users` (`balance`);
CREATE INDEX `idx_users_xp` ON `users` (`xp`);
CREATE INDEX `idx_transactions_amount` ON `users_transactions` (`amount`);
CREATE INDEX `idx_users_trades_amount` ON `users_trades` (`amount`);

-- Enable foreign key constraints
SET FOREIGN_KEY_CHECKS=1;
