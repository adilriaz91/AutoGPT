<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pharmacy_db');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // In a real environment, you might want to log this instead of echoing
    // die("ERROR: Could not connect. " . $e->getMessage());
}

// Site Configuration
define('SITE_URL', 'http://localhost:8000');
define('SITE_NAME', 'Pharmacy MS');

// Start Session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
