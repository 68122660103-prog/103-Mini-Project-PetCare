-- ============================================================================
-- PetCare Booking System (ระบบนัดหมายฝากเลี้ยงและอาบน้ำตัดขนสัตว์เลี้ยง)
-- Schema version: 1.0.0   |   สภาพแวดล้อม: XAMPP (Apache + PHP 8.2 + MariaDB)
--
-- วิธีใช้ (phpMyAdmin / XAMPP):
--   เปิด http://localhost/phpmyadmin -> แท็บ "นำเข้า" (Import) -> เลือกไฟล์นี้
--   -> ชุดอักขระ utf-8 -> กด "ดำเนินการ"
-- ============================================================================

CREATE DATABASE IF NOT EXISTS petcare_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE petcare_db;
SET NAMES utf8mb4;

-- 1) users: ผู้ใช้งาน (ลูกค้าและผู้ดูแลระบบ)
CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(100) NOT NULL,
  phone         VARCHAR(20)  NULL,
  role          ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- 2) pets: ข้อมูลสัตว์เลี้ยงของลูกค้า
CREATE TABLE pets (
  pet_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id  INT UNSIGNED NOT NULL,
  pet_name VARCHAR(100) NOT NULL,
  species  ENUM('dog','cat','other') NOT NULL,
  breed    VARCHAR(100) NULL,
  note     VARCHAR(255) NULL,
  PRIMARY KEY (pet_id),
  KEY idx_pets_user (user_id),
  CONSTRAINT fk_pets_user FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB;

-- 3) services: รายการบริการและราคา
CREATE TABLE services (
  service_id     INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  service_name   VARCHAR(100)  NOT NULL,
  price_per_unit DECIMAL(8,2)  NOT NULL,
  unit_type      ENUM('per_time','per_day') NOT NULL,
  is_active      TINYINT(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (service_id),
  UNIQUE KEY uq_services_name (service_name)
) ENGINE=InnoDB;

-- 4) appointments: การนัดหมายจองคิว
CREATE TABLE appointments (
  appointment_id INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  user_id        INT UNSIGNED  NOT NULL,
  pet_id         INT UNSIGNED  NOT NULL,
  service_id     INT UNSIGNED  NOT NULL,
  start_date     DATE          NOT NULL,
  days           INT UNSIGNED  NOT NULL DEFAULT 1,
  total_price    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status         ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (appointment_id),
  KEY idx_appointments_user (user_id, status),
  KEY idx_appointments_date (start_date, status),
  CONSTRAINT fk_appointments_user    FOREIGN KEY (user_id)    REFERENCES users (user_id),
  CONSTRAINT fk_appointments_pet     FOREIGN KEY (pet_id)     REFERENCES pets (pet_id),
  CONSTRAINT fk_appointments_service FOREIGN KEY (service_id) REFERENCES services (service_id),
  CONSTRAINT chk_appointments_days CHECK (days >= 1)
) ENGINE=InnoDB;

-- ============================================================================
-- ข้อมูลเริ่มต้นของระบบ (Initial Seed Data)
-- บัญชีเริ่มต้น: admin และ customer1 (รหัสผ่านทั้งสองบัญชีคือ admin1234)
-- ============================================================================
INSERT INTO users (username, password_hash, full_name, phone, role) VALUES
  ('admin',     '$2y$10$DkOo1ddSjA7kwHVLVG1Ypef7rj1Tb3XfmIfh6WEXbcXOMGVUviSAy', 'ผู้ดูแลระบบ', '0800000000', 'admin'),
  ('customer1', '$2y$10$DkOo1ddSjA7kwHVLVG1Ypef7rj1Tb3XfmIfh6WEXbcXOMGVUviSAy', 'สมชาย รักสัตว์', '0811111111', 'customer');

INSERT INTO pets (user_id, pet_name, species, breed, note) VALUES
  (2, 'โมจิ', 'cat', 'Scottish Fold', 'กลัวเสียงไดร์เป่าขน'),
  (2, 'บูบู้', 'dog', 'Pomeranian',    'แพ้แชมพูกลิ่นมะพร้าว');

INSERT INTO services (service_name, price_per_unit, unit_type, is_active) VALUES
  ('อาบน้ำตัดขนสุนัขเล็ก', 350.00, 'per_time', 1),
  ('อาบน้ำแมว',            300.00, 'per_time', 1),
  ('ฝากเลี้ยงสุนัข (รายวัน)', 250.00, 'per_day',  1),
  ('ฝากเลี้ยงแมว (รายวัน)',   200.00, 'per_day',  1);

INSERT INTO appointments (user_id, pet_id, service_id, start_date, days, total_price, status) VALUES
  (2, 1, 2, '2026-12-28', 1, 300.00, 'confirmed'),
  (2, 2, 3, '2026-12-29', 3, 750.00, 'pending');
