<?php
/**
 * MIAMI AQUA EXPERIENCE - Configuration File
 */

// Enable error reporting in development, adjust for production
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Base directory
define('ROOT_PATH', dirname(__DIR__));

// Load .env if exists
if (file_exists(ROOT_PATH . '/.env')) {
    $lines = file(ROOT_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if (!isset($_SERVER[$name]) && !isset($_ENV[$name])) {
                putenv("$name=$value");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

// Database configuration
// Set DB_CONNECTION to 'mysql' or 'sqlite'. If 'auto', it tests MySQL first and falls back to SQLite.
define('DB_CONNECTION', getenv('DB_CONNECTION') ?: 'auto');
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_DATABASE', getenv('DB_DATABASE') ?: 'miami_aqua');
define('DB_USERNAME', getenv('DB_USERNAME') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('SQLITE_FILE', ROOT_PATH . '/data/miami_aqua.sqlite');

// Stripe Configuration
define('STRIPE_SECRET_KEY', getenv('STRIPE_SECRET_KEY') ?: '');
define('STRIPE_PUBLISHABLE_KEY', getenv('STRIPE_PUBLISHABLE_KEY') ?: '');
define('STRIPE_WEBHOOK_SECRET', getenv('STRIPE_WEBHOOK_SECRET') ?: '');

// Determine if Stripe is properly configured
define('STRIPE_CONFIGURED', !empty(STRIPE_SECRET_KEY) && strpos(STRIPE_SECRET_KEY, 'sk_') === 0);

// Demo Mode: If Stripe is not configured or DEMO_MODE=true, demo payments are enabled
define('DEMO_MODE', getenv('DEMO_MODE') === 'true' || !STRIPE_CONFIGURED);

// Business Rules
define('EXPERIENCE_PRICING', [
    'efoil' => [
        'id' => 'efoil',
        'title' => 'E-Foil / E-Surf',
        'price' => 350.00,
        'duration' => 2, // hours
        'description' => 'Experience the excitement of riding above the water with an electric hydrofoil.'
    ],
    'wakesurf' => [
        'id' => 'wakesurf',
        'title' => 'Wake Surfing',
        'price' => 350.00,
        'duration' => 2, // hours
        'description' => 'Enjoy an exciting wake surfing experience behind a boat in Miami.'
    ]
]);

// Official daily time slots (Strictly as specified in requirements)
define('DAILY_TIME_SLOTS', [
    '09:30 AM',
    '12:30 PM',
    '03:30 PM'
]);

// Lock expiration in minutes for pending checkout sessions before slot is released
define('PENDING_LOCK_MINUTES', 20);

// Company Information
define('COMPANY_NAME', 'MIAMI AQUA EXPERIENCE');
define('COMPANY_LOCATION', 'Miami, Florida');
define('COMPANY_INSTAGRAM', 'https://www.instagram.com/miami.aquaexperience/');

// JSON response helper
function sendJsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

// Generate secure booking reference
function generateBookingRef(): string {
    $year = date('Y');
    $rand = strtoupper(bin2hex(random_bytes(3))); // 6 hex characters
    return "MA-{$year}-{$rand}";
}
