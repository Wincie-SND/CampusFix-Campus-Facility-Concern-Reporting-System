-- CampusFix schema for Laragon / MySQL 8+
-- Import this file in HeidiSQL or the Laragon database client.
CREATE DATABASE IF NOT EXISTS campusfix
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE campusfix;
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS migrations (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  migration varchar(255) NOT NULL,
  batch int NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  role varchar(20) NOT NULL DEFAULT 'student',
  email_verified_at timestamp NULL DEFAULT NULL,
  password varchar(255) NOT NULL,
  remember_token varchar(100) DEFAULT NULL,
  created_at timestamp NULL DEFAULT NULL,
  updated_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY users_email_unique (email),
  KEY users_role_index (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
  id char(36) NOT NULL,
  type varchar(255) NOT NULL,
  notifiable_type varchar(255) NOT NULL,
  notifiable_id bigint unsigned NOT NULL,
  data text NOT NULL,
  read_at timestamp NULL DEFAULT NULL,
  created_at timestamp NULL DEFAULT NULL,
  updated_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY notifications_notifiable_type_notifiable_id_index (notifiable_type, notifiable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
  email varchar(255) NOT NULL,
  token varchar(255) NOT NULL,
  created_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessions (
  id varchar(255) NOT NULL,
  user_id bigint unsigned DEFAULT NULL,
  ip_address varchar(45) DEFAULT NULL,
  user_agent text,
  payload longtext NOT NULL,
  last_activity int NOT NULL,
  PRIMARY KEY (id),
  KEY sessions_user_id_index (user_id),
  KEY sessions_last_activity_index (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS facility_concerns (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint unsigned NOT NULL,
  reviewed_by bigint unsigned DEFAULT NULL,
  reference_code varchar(40) DEFAULT NULL,
  category varchar(50) NOT NULL,
  title varchar(120) DEFAULT NULL,
  building varchar(120) DEFAULT NULL,
  location varchar(255) NOT NULL,
  description text NOT NULL,
  photo_path varchar(255) DEFAULT NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text,
  created_at timestamp NULL DEFAULT NULL,
  updated_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY facility_concerns_reference_code_unique (reference_code),
  KEY facility_concerns_category_index (category),
  KEY facility_concerns_status_index (status),
  KEY facility_concerns_user_id_created_at_index (user_id, created_at),
  KEY facility_concerns_reviewed_by_foreign (reviewed_by),
  CONSTRAINT facility_concerns_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT facility_concerns_reviewed_by_foreign_key FOREIGN KEY (reviewed_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @campusfix_title_exists = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'facility_concerns' AND COLUMN_NAME = 'title'
);
SET @campusfix_title_sql = IF(@campusfix_title_exists = 0,
  'ALTER TABLE facility_concerns ADD COLUMN title varchar(120) DEFAULT NULL AFTER category', 'SELECT 1');
PREPARE campusfix_title_stmt FROM @campusfix_title_sql;
EXECUTE campusfix_title_stmt;
DEALLOCATE PREPARE campusfix_title_stmt;

SET @campusfix_building_exists = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'facility_concerns' AND COLUMN_NAME = 'building'
);
SET @campusfix_building_sql = IF(@campusfix_building_exists = 0,
  'ALTER TABLE facility_concerns ADD COLUMN building varchar(120) DEFAULT NULL AFTER title', 'SELECT 1');
PREPARE campusfix_building_stmt FROM @campusfix_building_sql;
EXECUTE campusfix_building_stmt;
DEALLOCATE PREPARE campusfix_building_stmt;

INSERT IGNORE INTO migrations (migration, batch) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('2026_11_23_000001_create_facility_concerns_table', 1),
  ('2026_11_24_000001_normalize_admin_users_to_staff_role', 2),
  ('2026_11_24_000002_add_title_and_building_to_facility_concerns_table', 2),
  ('2026_12_16_000001_create_notifications_table', 3);

UPDATE users SET role = 'staff' WHERE role = 'admin';
DELETE FROM users WHERE email IN (
  'student1@campusfix.test',
  'student2@campusfix.test',
  'student3@campusfix.test',
  'guest@campusfix.test'
);

INSERT IGNORE INTO users (name, email, role, password, created_at, updated_at) VALUES
  ('CampusFix Administrator', 'campusfixws@gmail.com', 'staff', '$2y$12$2fzjLQQ/E/pgfBW33wSZ8OqsXejF/q1GJzmG/QuyX/S/cUY9pkfeS', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('CampusFix Faculty', 'eladnivek106@gmail.com', 'faculty', '$2y$12$x6jZS2Vw9ZGEljV3sxfite80/bwZBjQ2p8OQMyIPRfMmN3rQbaj4e', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('CampusFix Staff', 'staff@campusfix.test', 'staff', '$2y$12$XMkJM12.g2PIFoiIpN8B.OC5DxV3CptSWUM8xpl4pd9nKXRvgW.n6', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
