-- Startup compatibility migration
-- Aligns an existing database with the fields expected by the current Node server code.
-- Safe to run multiple times on MySQL/MariaDB versions that support IF NOT EXISTS on ADD COLUMN.

USE `casino`;

ALTER TABLE `roulette_bets`
  ADD COLUMN IF NOT EXISTS `name` VARCHAR(255) NULL AFTER `userid`,
  ADD COLUMN IF NOT EXISTS `avatar` VARCHAR(255) NULL AFTER `name`,
  ADD COLUMN IF NOT EXISTS `xp` BIGINT DEFAULT 0 AFTER `avatar`,
  ADD COLUMN IF NOT EXISTS `color` VARCHAR(20) NULL AFTER `amount`,
  ADD COLUMN IF NOT EXISTS `game_id` BIGINT NULL AFTER `color`;

ALTER TABLE `crash_bets`
  ADD COLUMN IF NOT EXISTS `name` VARCHAR(255) NULL AFTER `userid`,
  ADD COLUMN IF NOT EXISTS `avatar` VARCHAR(255) NULL AFTER `name`,
  ADD COLUMN IF NOT EXISTS `xp` BIGINT DEFAULT 0 AFTER `avatar`,
  ADD COLUMN IF NOT EXISTS `game_id` BIGINT NULL AFTER `amount`,
  ADD COLUMN IF NOT EXISTS `auto_cashout` DECIMAL(10,2) DEFAULT 0 AFTER `game_id`,
  ADD COLUMN IF NOT EXISTS `cashedout` INT DEFAULT 0 AFTER `auto_cashout`,
  ADD COLUMN IF NOT EXISTS `point_cashedout` DECIMAL(10,2) DEFAULT 0 AFTER `cashedout`;

ALTER TABLE `jackpot_bets`
  ADD COLUMN IF NOT EXISTS `name` VARCHAR(255) NULL AFTER `userid`,
  ADD COLUMN IF NOT EXISTS `avatar` VARCHAR(255) NULL AFTER `name`,
  ADD COLUMN IF NOT EXISTS `xp` BIGINT DEFAULT 0 AFTER `avatar`,
  ADD COLUMN IF NOT EXISTS `ticket_min` BIGINT DEFAULT 0 AFTER `amount`,
  ADD COLUMN IF NOT EXISTS `ticket_max` BIGINT DEFAULT 0 AFTER `ticket_min`,
  ADD COLUMN IF NOT EXISTS `gameid` BIGINT NULL AFTER `ticket_max`;

CREATE TABLE IF NOT EXISTS `rain_history` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `amount` DECIMAL(18,8) DEFAULT 0,
  `time_roll` BIGINT NOT NULL,
  `time_create` BIGINT NOT NULL,
  `ended` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rain_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `level` INT DEFAULT 1,
  `tickets` VARCHAR(64),
  `id_rain` BIGINT NOT NULL,
  `winning` DECIMAL(18,8) DEFAULT 0,
  `time` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rain_tips` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NOT NULL,
  `amount` DECIMAL(18,8) NOT NULL,
  `id_rain` BIGINT NOT NULL,
  `time` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
