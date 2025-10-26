<?php
/**
 * Konfigurasi Environment
 */

// Environment setting
define('ENVIRONMENT', 'development'); // development, production

// Base URL
define('BASE_URL', 'http://localhost/b2b-lead-generation');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'b2b_db');
define('DB_USER', 'root');
define('DB_PASS', 'password');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('SITE_NAME', 'B2B Solutions - PT Haraka Multi Faedah');
define('SITE_EMAIL', 'info@b2bsolutions.com');
define('ADMIN_EMAIL', 'admin@b2bsolutions.com');

// Security Settings
define('MAX_LOGIN_ATTEMPTS', 5);
define('SESSION_TIMEOUT', 3600); // 1 hour

// File Upload Settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// Error Reporting based on environment
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Asia/Jakarta');
?>