<?php
/**
 * Application Configuration
 * SMP Sekolah Alam
 */

// Output buffering to prevent header issues
if (ob_get_level() === 0) {
    ob_start();
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting settings (Development: E_ALL, Production: 0)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'sekolah_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

// Application environment
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// Error reporting
if (APP_ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', '0');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Site Information Default Fallbacks
define('SITE_NAME', 'SMP Sekolah Alam');
define('PRIMARY_COLOR', '#2E7D32');
define('SECONDARY_COLOR', '#1976D2');

// Path constants
define('BASE_DIR', dirname(__DIR__));

// Dynamic BASE_URL calculation
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')) : '';
$baseDir = str_replace('\\', '/', BASE_DIR);

$baseUrl = '';
if (!empty($docRoot) && strpos($baseDir, $docRoot) === 0) {
    $baseUrl = substr($baseDir, strlen($docRoot));
} else {
    $baseUrl = '/smp-samba';
}

define('BASE_URL', rtrim($baseUrl, '/'));
define('UPLOAD_DIR', BASE_DIR . '/assets/uploads/');
define('UPLOAD_URL', BASE_URL . '/assets/uploads/');
