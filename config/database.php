<?php
/**
 * MIAMI AQUA EXPERIENCE - Database Manager
 * Supports MySQL & SQLite with auto-initialization and fallback.
 */

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;
    private static string $activeDriver = '';

    public static function getConnection(): PDO {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $connectionType = DB_CONNECTION;

        // Try MySQL if specified or auto
        if ($connectionType === 'mysql' || $connectionType === 'auto') {
            try {
                $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, DB_PORT);
                $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => 2
                ]);

                // Ensure database exists
                $dbName = DB_DATABASE;
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo->exec("USE `{$dbName}`");

                self::$instance = $pdo;
                self::$activeDriver = 'mysql';
                self::initializeMySQLTables($pdo);
                return self::$instance;
            } catch (Throwable $e) {
                // If auto, proceed to SQLite fallback
                if ($connectionType === 'mysql') {
                    throw new RuntimeException("MySQL connection failed: " . $e->getMessage());
                }
                // Auto fallback to SQLite
            }
        }

        // SQLite fallback
        try {
            $sqliteDir = dirname(SQLITE_FILE);
            if (!is_dir($sqliteDir)) {
                mkdir($sqliteDir, 0755, true);
            }

            $pdo = new PDO('sqlite:' . SQLITE_FILE, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            // SQLite optimizations
            $pdo->exec('PRAGMA journal_mode = WAL;');
            $pdo->exec('PRAGMA foreign_keys = ON;');

            self::$instance = $pdo;
            self::$activeDriver = 'sqlite';
            self::initializeSQLiteTables($pdo);
            return self::$instance;
        } catch (Throwable $e) {
            throw new RuntimeException("Database connection error: " . $e->getMessage());
        }
    }

    public static function getActiveDriver(): string {
        return self::$activeDriver;
    }

    private static function initializeMySQLTables(PDO $pdo): void {
        $pdo->exec("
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
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `participants` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `booking_id` INT NOT NULL,
              `participant_num` INT NOT NULL,
              `full_name` VARCHAR(150) NOT NULL,
              `phone` VARCHAR(50) NOT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              CONSTRAINT `fk_booking_participant` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    }

    private static function initializeSQLiteTables(PDO $pdo): void {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS bookings (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              booking_ref TEXT NOT NULL UNIQUE,
              experience_type TEXT NOT NULL,
              experience_title TEXT NOT NULL,
              duration_hours INTEGER NOT NULL DEFAULT 2,
              price_per_person REAL NOT NULL DEFAULT 350.00,
              participants_count INTEGER NOT NULL DEFAULT 1,
              total_price REAL NOT NULL,
              booking_date TEXT NOT NULL,
              time_slot TEXT NOT NULL,
              primary_name TEXT NOT NULL,
              primary_email TEXT NOT NULL,
              primary_phone TEXT NOT NULL,
              notes TEXT,
              status TEXT NOT NULL DEFAULT 'pending',
              payment_status TEXT NOT NULL DEFAULT 'unpaid',
              payment_method TEXT,
              stripe_session_id TEXT,
              stripe_payment_intent TEXT,
              created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
              updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $pdo->exec("
            CREATE INDEX IF NOT EXISTS idx_booking_slot ON bookings (booking_date, time_slot, status);
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS participants (
              id INTEGER PRIMARY KEY AUTOINCREMENT,
              booking_id INTEGER NOT NULL,
              participant_num INTEGER NOT NULL,
              full_name TEXT NOT NULL,
              phone TEXT NOT NULL,
              created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
              FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
            );
        ");
    }
}
