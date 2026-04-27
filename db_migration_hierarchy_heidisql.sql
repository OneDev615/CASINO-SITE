-- Hierarchy + internal credits migration (HeidiSQL/MySQL compatible)
-- Safe to run multiple times.
USE `casino`;

DROP PROCEDURE IF EXISTS `add_column_if_missing_h`;
DELIMITER $$
CREATE PROCEDURE `add_column_if_missing_h`(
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

DROP PROCEDURE IF EXISTS `add_index_if_missing_h`;
DELIMITER $$
CREATE PROCEDURE `add_index_if_missing_h`(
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

-- Extend users with hierarchy + control fields
CALL add_column_if_missing_h('users', 'account_type', 'VARCHAR(16) NOT NULL DEFAULT ''player'' AFTER `rank`');
CALL add_column_if_missing_h('users', 'parent_userid', 'BIGINT NULL AFTER `account_type`');
CALL add_column_if_missing_h('users', 'created_by_userid', 'BIGINT NULL AFTER `parent_userid`');
CALL add_column_if_missing_h('users', 'is_active', 'TINYINT(1) NOT NULL DEFAULT 1 AFTER `created_by_userid`');
CALL add_column_if_missing_h('users', 'transfer_daily_limit', 'DECIMAL(18,8) NOT NULL DEFAULT 1000000.00000000 AFTER `is_active`');
CALL add_column_if_missing_h('users', 'transfer_single_limit', 'DECIMAL(18,8) NOT NULL DEFAULT 100000.00000000 AFTER `transfer_daily_limit`');
CALL add_column_if_missing_h('users', 'commission_bps', 'INT NOT NULL DEFAULT 0 AFTER `transfer_single_limit`');

CALL add_index_if_missing_h('users', 'idx_users_parent_userid', '`parent_userid`');
CALL add_index_if_missing_h('users', 'idx_users_account_type', '`account_type`');
CALL add_index_if_missing_h('users', 'idx_users_created_by_userid', '`created_by_userid`');

-- Normalize account_type from rank on existing rows
UPDATE `users`
SET `account_type` = CASE
  WHEN `rank` IN (1, 100) THEN 'admin'
  WHEN `rank` = 2 THEN 'agent'
  ELSE 'player'
END
WHERE `account_type` IS NULL OR `account_type` = '';

-- Tree closure table (ancestor / descendant / depth) for scalable checks
CREATE TABLE IF NOT EXISTS `users_tree_paths` (
  `ancestor_userid` BIGINT NOT NULL,
  `descendant_userid` BIGINT NOT NULL,
  `depth` INT NOT NULL,
  PRIMARY KEY (`ancestor_userid`, `descendant_userid`),
  INDEX `idx_tree_descendant` (`descendant_userid`),
  INDEX `idx_tree_depth` (`depth`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Internal credits ledger
CREATE TABLE IF NOT EXISTS `credits_ledger` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `tx_type` VARCHAR(32) NOT NULL, -- mint, transfer, reclaim, commission
  `from_userid` BIGINT NULL,
  `to_userid` BIGINT NULL,
  `amount` DECIMAL(18,8) NOT NULL,
  `status` VARCHAR(16) NOT NULL DEFAULT 'done',
  `meta` JSON NULL,
  `created_at` BIGINT NOT NULL,
  INDEX `idx_credits_ledger_from` (`from_userid`),
  INDEX `idx_credits_ledger_to` (`to_userid`),
  INDEX `idx_credits_ledger_created` (`created_at`),
  INDEX `idx_credits_ledger_type` (`tx_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional commission profile by level distance
CREATE TABLE IF NOT EXISTS `commission_levels` (
  `level_depth` INT NOT NULL PRIMARY KEY,
  `commission_bps` INT NOT NULL DEFAULT 0,
  `updated_at` BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `commission_levels` (`level_depth`, `commission_bps`, `updated_at`)
SELECT 1, 0, UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `commission_levels` WHERE `level_depth` = 1);

DROP PROCEDURE IF EXISTS `add_column_if_missing_h`;
DROP PROCEDURE IF EXISTS `add_index_if_missing_h`;
