<?php
/**
 * Ana Siomai FC POS - Configuration Example
 * 
 * Copy this file to config.php and modify the settings for your environment.
 * This file contains example configurations for production deployment.
 */

// Database Configuration
define('DB_TYPE', 'sqlite'); // sqlite, mysql, pgsql
define('DB_PATH', __DIR__ . '/anasiomai_records.db'); // For SQLite
define('DB_HOST', 'localhost'); // For MySQL/PostgreSQL
define('DB_NAME', 'anasiomai_pos'); // For MySQL/PostgreSQL
define('DB_USER', 'your_username'); // For MySQL/PostgreSQL
define('DB_PASS', 'your_password'); // For MySQL/PostgreSQL

// Application Settings
define('APP_NAME', 'Ana Siomai FC POS');
define('APP_VERSION', '1.0.0');
define('DEBUG_MODE', false); // Set to false in production
define('TIMEZONE', 'Asia/Manila');

// Security Settings
define('SESSION_TIMEOUT', 7200); // 2 hours in seconds
define('ENABLE_HTTPS_ONLY', false); // Set to true in production with SSL
define('STRONG_PASSWORDS', true); // Enforce strong password requirements

// Business Settings
define('DEFAULT_TAX_RATE', 12.00); // Default VAT rate
define('DEFAULT_CURRENCY', '₱'); // Philippine Peso
define('RECEIPT_FOOTER', 'Thank you for choosing Ana Siomai FC!');

// Archive Settings
define('AUTO_ARCHIVE_DAYS', 90); // Archive transactions older than 90 days
define('MAX_ACTIVE_TRANSACTIONS', 10000); // Archive when exceeding this count

// Backup Settings
define('BACKUP_ENABLED', true);
define('BACKUP_PATH', './backups/'); // Backup directory
define('BACKUP_RETENTION_DAYS', 30); // Keep backups for 30 days

// Email Settings (for future notifications)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-email-password');
define('ADMIN_EMAIL', 'admin@anasiomai.com');

// Feature Flags
define('FEATURE_CUSTOMER_MANAGEMENT', false); // Coming soon
define('FEATURE_INVENTORY_TRACKING', false); // Coming soon
define('FEATURE_MULTI_LOCATION', false); // Coming soon
define('FEATURE_REAL_TIME_SYNC', false); // Coming soon

// Performance Settings
define('CACHE_ENABLED', true);
define('CACHE_TIMEOUT', 3600); // 1 hour
define('MAX_EXPORT_RECORDS', 50000); // Limit for CSV exports

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting based on debug mode
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Session configuration
ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
ini_set('session.cookie_lifetime', SESSION_TIMEOUT);

if (ENABLE_HTTPS_ONLY) {
    ini_set('session.cookie_secure', 1);
    ini_set('session.cookie_httponly', 1);
}

/**
 * Custom configuration loader
 * Add any additional configuration logic here
 */
class Config {
    
    public static function get($key, $default = null) {
        return defined($key) ? constant($key) : $default;
    }
    
    public static function isProduction() {
        return !DEBUG_MODE;
    }
    
    public static function isDevelopment() {
        return DEBUG_MODE;
    }
    
    public static function getDbConfig() {
        return [
            'type' => DB_TYPE,
            'path' => DB_PATH,
            'host' => DB_HOST,
            'name' => DB_NAME,
            'user' => DB_USER,
            'pass' => DB_PASS
        ];
    }
}

// Security: Prevent direct access to this file
if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    http_response_code(403);
    exit('Direct access forbidden');
}
?>