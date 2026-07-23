<?php
/**
 * Database Configuration File
 * Portfolio Website - Sunand Kumar Gupta
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio_db');

// Site Configuration
define('SITE_NAME', 'Sunand Kumar Gupta - Portfolio');
define('SITE_EMAIL', 'sunandkumar2007@gmail.com');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
