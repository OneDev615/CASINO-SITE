USE `casino`;

CREATE TABLE IF NOT EXISTS `white_label_settings` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT NULL,
  `updated_at` BIGINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'brand_logo', '/template/img/logogg.png', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'brand_logo');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'brand_logo_min', '/template/img/logo.png', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'brand_logo_min');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'brand_name', 'Casino', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'brand_name');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'theme_main', '#3BC117', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'theme_main');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'theme_bg_body', '#17181a', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'theme_bg_body');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'theme_bg_dark', '#1c1e22', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'theme_bg_dark');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'theme_bg_light', '#24262b', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'theme_bg_light');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'theme_text', '#ffffff', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'theme_text');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'deposits_enabled', '1', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'deposits_enabled');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'withdraws_enabled', '1', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'withdraws_enabled');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'slots_enabled', '1', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'slots_enabled');

INSERT INTO `white_label_settings` (`setting_key`, `setting_value`, `updated_at`)
SELECT 'sportsbook_enabled', '1', UNIX_TIMESTAMP()
WHERE NOT EXISTS (SELECT 1 FROM `white_label_settings` WHERE `setting_key` = 'sportsbook_enabled');
