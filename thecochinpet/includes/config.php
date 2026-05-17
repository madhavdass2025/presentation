<?php
// Global Configuration
define('APP_NAME', 'The Cochin Pets');
define('BASE_URL', 'http://localhost/thecochinpet'); // Adjust as needed

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'thecochinpets');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
