-- MIAMI AQUA EXPERIENCE Database Schema
-- Compatible with MySQL 5.7+ / MySQL 8.0+ / MariaDB 10+

CREATE DATABASE IF NOT EXISTS `miami_aqua` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `miami_aqua`;

-- Bookings table
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_ref` VARCHAR(32) NOT NULL UNIQUE,
  `experience_type` VARCHAR(50) NOT NULL,
  `experience_title` VARCHAR(100) NOT NULL,
  `duration_hours` INT NOT NULL DEFAULT 2,
  `price_per_person` DECIMAL(10,2) NOT NULL DEFAULT 350.00,
  `participants_count` INT NOT NULL DEFAULT 1,
  `total_price` DECIMAL(10,2) NOT NULL,
  `booking_date` DATE NOT NULL,
  `time_slot` VARCHAR(20) NOT NULL,
  `primary_name` VARCHAR(150) NOT NULL,
  `primary_email` VARCHAR(150) NOT NULL,
  `primary_phone` VARCHAR(50) NOT NULL,
  `notes` TEXT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
  `payment_status` VARCHAR(30) NOT NULL DEFAULT 'unpaid',
  `payment_method` VARCHAR(50) DEFAULT NULL,
  `stripe_session_id` VARCHAR(255) DEFAULT NULL,
  `stripe_payment_intent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_slot` (`booking_date`, `time_slot`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Participants table
CREATE TABLE IF NOT EXISTS `participants` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_id` INT NOT NULL,
  `participant_num` INT NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_booking_participant` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
