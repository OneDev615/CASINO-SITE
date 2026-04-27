-- HeidiSQL / MySQL compatible migration (without ADD COLUMN IF NOT EXISTS)
-- Usage: open in HeidiSQL, select your server, execute the whole script.

USE `casino`;

-- Ensure core tables exist (minimal base structure)
CREATE TABLE IF NOT EXISTS `roulette_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NULL,
  `amount` DECIMAL(18,8) NULL,
  `time` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crash_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NULL,
  `amount` DECIMAL(18,8) NULL,
  `time` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jackpot_bets` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userid` BIGINT NULL,
  `amount` DECIMAL(18,8) NULL,
  `time` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE IF NOT EXISTS `rewards` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `reward` DECIMAL(18,8) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `referral_requirements` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `req` DECIMAL(18,8) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP PROCEDURE IF EXISTS `add_column_if_missing`;
DELIMITER $$
CREATE PROCEDURE `add_column_if_missing`(
  IN p_table VARCHAR(64),
  IN p_column VARCHAR(64),
  IN p_definition TEXT
)
BEGIN
  IF NOT EXISTS (
    SELECT 1
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = p_table
      AND COLUMN_NAME = p_column
  ) THEN
    SET @sql = CONCAT(
      'ALTER TABLE `', p_table, '` ADD COLUMN `', p_column, '` ', p_definition
    );
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS `add_index_if_missing`;
DELIMITER $$
CREATE PROCEDURE `add_index_if_missing`(
  IN p_table VARCHAR(64),
  IN p_index VARCHAR(64),
  IN p_cols TEXT
)
BEGIN
  IF NOT EXISTS (
    SELECT 1
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = p_table
      AND INDEX_NAME = p_index
  ) THEN
    SET @sql = CONCAT(
      'ALTER TABLE `', p_table, '` ADD INDEX `', p_index, '` (', p_cols, ')'
    );
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END$$
DELIMITER ;

-- roulette_bets
CALL add_column_if_missing('roulette_bets', 'name', 'VARCHAR(255) NULL AFTER `userid`');
CALL add_column_if_missing('roulette_bets', 'avatar', 'VARCHAR(255) NULL AFTER `name`');
CALL add_column_if_missing('roulette_bets', 'xp', 'BIGINT DEFAULT 0 AFTER `avatar`');
CALL add_column_if_missing('roulette_bets', 'color', 'VARCHAR(20) NULL AFTER `amount`');
CALL add_column_if_missing('roulette_bets', 'game_id', 'BIGINT NULL AFTER `color`');
CALL add_index_if_missing('roulette_bets', 'userid_idx', '`userid`');
CALL add_index_if_missing('roulette_bets', 'game_id_idx', '`game_id`');

-- crash_bets
CALL add_column_if_missing('crash_bets', 'name', 'VARCHAR(255) NULL AFTER `userid`');
CALL add_column_if_missing('crash_bets', 'avatar', 'VARCHAR(255) NULL AFTER `name`');
CALL add_column_if_missing('crash_bets', 'xp', 'BIGINT DEFAULT 0 AFTER `avatar`');
CALL add_column_if_missing('crash_bets', 'game_id', 'BIGINT NULL AFTER `amount`');
CALL add_column_if_missing('crash_bets', 'auto_cashout', 'DECIMAL(10,2) DEFAULT 0 AFTER `game_id`');
CALL add_column_if_missing('crash_bets', 'cashedout', 'INT DEFAULT 0 AFTER `auto_cashout`');
CALL add_column_if_missing('crash_bets', 'point_cashedout', 'DECIMAL(10,2) DEFAULT 0 AFTER `cashedout`');
CALL add_index_if_missing('crash_bets', 'userid_idx', '`userid`');
CALL add_index_if_missing('crash_bets', 'game_id_idx', '`game_id`');

-- jackpot_bets
CALL add_column_if_missing('jackpot_bets', 'name', 'VARCHAR(255) NULL AFTER `userid`');
CALL add_column_if_missing('jackpot_bets', 'avatar', 'VARCHAR(255) NULL AFTER `name`');
CALL add_column_if_missing('jackpot_bets', 'xp', 'BIGINT DEFAULT 0 AFTER `avatar`');
CALL add_column_if_missing('jackpot_bets', 'ticket_min', 'BIGINT DEFAULT 0 AFTER `amount`');
CALL add_column_if_missing('jackpot_bets', 'ticket_max', 'BIGINT DEFAULT 0 AFTER `ticket_min`');
CALL add_column_if_missing('jackpot_bets', 'gameid', 'BIGINT NULL AFTER `ticket_max`');
CALL add_index_if_missing('jackpot_bets', 'userid_idx', '`userid`');
CALL add_index_if_missing('jackpot_bets', 'gameid_idx', '`gameid`');

-- rain tables indexes
CALL add_column_if_missing('rain_history', 'amount', 'DECIMAL(18,8) DEFAULT 0');
CALL add_column_if_missing('rain_history', 'time_roll', 'BIGINT NOT NULL');
CALL add_column_if_missing('rain_history', 'time_create', 'BIGINT NOT NULL');
CALL add_column_if_missing('rain_history', 'ended', 'INT DEFAULT 0');

CALL add_column_if_missing('rain_bets', 'level', 'INT DEFAULT 1');
CALL add_column_if_missing('rain_bets', 'tickets', 'VARCHAR(64) NULL');
CALL add_column_if_missing('rain_bets', 'id_rain', 'BIGINT NOT NULL');
CALL add_column_if_missing('rain_bets', 'winning', 'DECIMAL(18,8) DEFAULT 0');
CALL add_column_if_missing('rain_bets', 'time', 'BIGINT NOT NULL');

CALL add_column_if_missing('rain_tips', 'amount', 'DECIMAL(18,8) NOT NULL');
CALL add_column_if_missing('rain_tips', 'id_rain', 'BIGINT NOT NULL');
CALL add_column_if_missing('rain_tips', 'time', 'BIGINT NOT NULL');

CALL add_index_if_missing('rain_history', 'ended_idx', '`ended`');
CALL add_index_if_missing('rain_history', 'time_roll_idx', '`time_roll`');
CALL add_index_if_missing('rain_bets', 'userid_idx', '`userid`');
CALL add_index_if_missing('rain_bets', 'id_rain_idx', '`id_rain`');
CALL add_index_if_missing('rain_tips', 'userid_idx', '`userid`');
CALL add_index_if_missing('rain_tips', 'id_rain_idx', '`id_rain`');

-- info table compatibility (core/config.php expected fields)
CALL add_column_if_missing('info', 'port', 'INT NOT NULL DEFAULT 2053');
CALL add_column_if_missing('info', 'levelstart', 'INT DEFAULT 500');
CALL add_column_if_missing('info', 'levelnext', 'DECIMAL(10,4) DEFAULT 0.235');
CALL add_column_if_missing('info', 'maintenance', 'INT DEFAULT 0');
CALL add_column_if_missing('info', 'maintenance_message', 'TEXT NULL');
CALL add_column_if_missing('info', 'steam', 'VARCHAR(255) NULL');
CALL add_column_if_missing('info', 'twitter', 'VARCHAR(255) NULL');
CALL add_column_if_missing('info', 'facebook', 'VARCHAR(255) NULL');
CALL add_column_if_missing('info', 'telegram', 'VARCHAR(255) NULL');
CALL add_column_if_missing('info', 'discord', 'VARCHAR(255) NULL');
CALL add_column_if_missing('info', 'instagram', 'VARCHAR(255) NULL');

-- Minimal seed data for first boot
INSERT INTO `info` (`name`, `url`, `port`, `description`, `keywords`, `metadesc`, `lang`, `referralcomission`, `afcomdeposit`, `afcombet`, `levelstart`, `levelnext`, `maintenance`, `maintenance_message`)
SELECT 'Casino', 'http://casino-site.test:8080', 2053, 'Local casino instance', 'casino', 'Local casino', 'en', 10.00, 5.00, 2.00, 500, 0.235, 0, ''
WHERE NOT EXISTS (SELECT 1 FROM `info` LIMIT 1);

INSERT INTO `rewards` (`name`, `reward`)
SELECT 'google', 0.00 WHERE NOT EXISTS (SELECT 1 FROM `rewards` WHERE `name` = 'google');
INSERT INTO `rewards` (`name`, `reward`)
SELECT 'facebook', 0.50 WHERE NOT EXISTS (SELECT 1 FROM `rewards` WHERE `name` = 'facebook');
INSERT INTO `rewards` (`name`, `reward`)
SELECT 'steam', 0.00 WHERE NOT EXISTS (SELECT 1 FROM `rewards` WHERE `name` = 'steam');
INSERT INTO `rewards` (`name`, `reward`)
SELECT 'refferal_code', 0.05 WHERE NOT EXISTS (SELECT 1 FROM `rewards` WHERE `name` = 'refferal_code');
INSERT INTO `rewards` (`name`, `reward`)
SELECT 'daily_start', 0.00 WHERE NOT EXISTS (SELECT 1 FROM `rewards` WHERE `name` = 'daily_start');
INSERT INTO `rewards` (`name`, `reward`)
SELECT 'daily_step', 0.02 WHERE NOT EXISTS (SELECT 1 FROM `rewards` WHERE `name` = 'daily_step');

INSERT INTO `referral_requirements` (`req`)
SELECT 0.00 WHERE NOT EXISTS (SELECT 1 FROM `referral_requirements` WHERE `req` = 0.00);
INSERT INTO `referral_requirements` (`req`)
SELECT 200.00 WHERE NOT EXISTS (SELECT 1 FROM `referral_requirements` WHERE `req` = 200.00);
INSERT INTO `referral_requirements` (`req`)
SELECT 500.00 WHERE NOT EXISTS (SELECT 1 FROM `referral_requirements` WHERE `req` = 500.00);

CREATE TABLE IF NOT EXISTS `apis` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `key` VARCHAR(255),
  `secret` VARCHAR(255),
  `url` VARCHAR(255),
  `status` INT DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `apis` (`name`, `key`, `secret`, `url`, `status`)
SELECT 'mortalsoft', '', '', '', 1
WHERE NOT EXISTS (SELECT 1 FROM `apis` WHERE `name` = 'mortalsoft');
INSERT INTO `apis` (`name`, `key`, `secret`, `url`, `status`)
SELECT 'recaptcha', '', '', '', 1
WHERE NOT EXISTS (SELECT 1 FROM `apis` WHERE `name` = 'recaptcha');

DROP PROCEDURE IF EXISTS `add_column_if_missing`;
DROP PROCEDURE IF EXISTS `add_index_if_missing`;
