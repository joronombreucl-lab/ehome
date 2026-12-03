<?php
declare(strict_types=1);

// ============================================================================
// EHome Improvement Center Inc. - Configuration (InfinityFree & Local Ready)
// ============================================================================

// Update these credentials with your InfinityFree MySQL Database details
// found under Control Panel -> MySQL Databases
define('DB_HOST', 'localhost');        // e.g., sqlXXX.infinityfree.com
define('DB_NAME', 'ehome');            // e.g., if0_12345678_ehome
define('DB_USER', 'root');             // e.g., if0_12345678
define('DB_PASS', '');                 // Your vPanel / MySQL password
define('DB_CHARSET', 'utf8mb4');

// Environment: set to false in production (InfinityFree)
define('APP_DEBUG', false);

// Upload limits
define('MAX_UPLOAD_BYTES', 4 * 1024 * 1024); // 4 MB
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]);

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PRODUCTS_DIR', ROOT_PATH . '/uploads/products');
define('UPLOAD_BANNERS_DIR', ROOT_PATH . '/uploads/banners');

date_default_timezone_set('Asia/Manila');

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}