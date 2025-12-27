-- Chimutsugu予約システム用テーブル作成SQL
-- PhpMyAdminで実行してください

CREATE TABLE IF NOT EXISTS `wp_chimutsugu_bookings` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `employees` varchar(50) DEFAULT NULL,
  `plan` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `preferred_datetime_1` datetime NOT NULL,
  `preferred_datetime_2` datetime DEFAULT NULL,
  `preferred_datetime_3` datetime DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `synced_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
