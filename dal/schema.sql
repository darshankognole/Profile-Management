-- ============================================================================
-- Tradebook: one-time database setup (MySQL 5.7+ / 8.x)
-- Safe to run more than once: it never drops or overwrites existing tables.
-- Every object is fully qualified (tradebook.xxx), so it cannot land in
-- another database no matter which database is selected when you run it.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `tradebook`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tradebook`.`profiles` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code`          VARCHAR(12)  NULL,
  `profile_type`  ENUM('Party','Broker') NOT NULL,
  `profile_name`  VARCHAR(100) NOT NULL,
  `perm_address`  VARCHAR(250) NOT NULL,
  `perm_pin`      CHAR(6)      NOT NULL,
  `perm_city`     VARCHAR(50)  NOT NULL,
  `perm_district` VARCHAR(50)  NOT NULL,
  `perm_state`    VARCHAR(60)  NOT NULL,
  `temp_address`  VARCHAR(250) NOT NULL,
  `temp_pin`      CHAR(6)      NOT NULL,
  `temp_city`     VARCHAR(50)  NOT NULL,
  `temp_district` VARCHAR(50)  NOT NULL,
  `temp_state`    VARCHAR(60)  NOT NULL,
  `tds`           TINYINT(1)   NOT NULL DEFAULT 0,
  `pan`           CHAR(10)     NOT NULL,
  `gst`           CHAR(15)     NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_profiles_code` (`code`),
  UNIQUE KEY `uq_profiles_pan`  (`pan`)      -- remove this line if one PAN may have several profiles
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tradebook`.`profile_contacts` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `profile_id`  INT UNSIGNED NOT NULL,
  `type`        ENUM('mobile','email') NOT NULL,
  `value`       VARCHAR(254) NOT NULL,
  `sort_order`  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_contacts_profile` (`profile_id`),
  CONSTRAINT `fk_contacts_profile` FOREIGN KEY (`profile_id`)
    REFERENCES `tradebook`.`profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- ONLY IF an earlier broken attempt left half-made tables in `tradebook`,
-- run these two lines FIRST (this deletes their data), then run the file again:
--   DROP TABLE IF EXISTS `tradebook`.`profile_contacts`;
--   DROP TABLE IF EXISTS `tradebook`.`profiles`;
-- ----------------------------------------------------------------------------