-- SI-PINJAM / UNINDRA. MySQL 8+ atau MariaDB 10.4+ (XAMPP)
-- Import file ini dahulu lewat phpMyAdmin. Akun demo dibuat oleh scripts/seed.php.
CREATE DATABASE IF NOT EXISTS si_pinjam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE si_pinjam;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  identifier VARCHAR(30) NOT NULL UNIQUE,
  role ENUM('mahasiswa','dosen','admin') NOT NULL DEFAULT 'mahasiswa',
  password_hash VARCHAR(255) NOT NULL,
  email_verified_at DATETIME NULL,
  verification_token_hash CHAR(64) NULL,
  verification_expires_at DATETIME NULL,
  reset_token_hash CHAR(64) NULL,
  reset_expires_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role (role),
  INDEX idx_users_verify (verification_token_hash),
  INDEX idx_users_reset (reset_token_hash)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS facilities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  category ENUM('Ruang Kelas','Aula','Proyektor','Audio','Laptop','Lainnya') NOT NULL DEFAULT 'Lainnya',
  location VARCHAR(160) NOT NULL,
  capacity INT UNSIGNED NOT NULL DEFAULT 0,
  unit_total INT UNSIGNED NOT NULL DEFAULT 1,
  description TEXT NULL,
  specifications TEXT NULL,
  status ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_facility_status_category (status, category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(30) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NOT NULL,
  facility_id BIGINT UNSIGNED NOT NULL,
  start_at DATETIME NOT NULL,
  end_at DATETIME NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  purpose VARCHAR(500) NOT NULL,
  pic_name VARCHAR(120) NOT NULL,
  status ENUM('pending','approved','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
  admin_note VARCHAR(500) NULL,
  reviewed_by BIGINT UNSIGNED NULL,
  reviewed_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_booking_facility FOREIGN KEY (facility_id) REFERENCES facilities(id),
  CONSTRAINT fk_booking_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT chk_booking_range CHECK (end_at > start_at),
  CONSTRAINT chk_booking_quantity CHECK (quantity >= 1),
  INDEX idx_bookings_overlap (facility_id, status, start_at, end_at),
  INDEX idx_bookings_user (user_id, created_at),
  INDEX idx_bookings_status_created (status, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  booking_id BIGINT UNSIGNED NULL,
  title VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  dedupe_key VARCHAR(191) NULL UNIQUE,
  read_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
  INDEX idx_notification_user_read (user_id, read_at, created_at)
) ENGINE=InnoDB;
