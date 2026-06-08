<?php
// backend/config/database.php
// Database Connection Configuration

// Check if .env configuration file exists and load it
$env_file = __DIR__ . '/.env';
if (file_exists($env_file)) {
    require_once $env_file;
}

$host = defined('DB_HOST') ? DB_HOST : "127.0.0.1";
$username = defined('DB_USER') ? DB_USER : "root";
$password = defined('DB_PASSWORD') ? DB_PASSWORD : "";
$database = defined('DB_NAME') ? DB_NAME : "water_supply";

$conn = new mysqli($host, $username, $password, $database);

// Check connection with detailed error reporting
if ($conn->connect_error) {
    // Log error for debugging (don't expose in production)
    error_log("Database Connection Error: " . $conn->connect_error);
    
    // User-friendly error message
    die("
    <div style='font-family: Arial; padding: 20px; background: #ffe0e0; border: 1px solid #cc0000; border-radius: 5px; margin: 20px;'>
        <h2 style='color: #cc0000;'>Database Connection Failed</h2>
        <p>We're unable to connect to the database. Please:</p>
        <ul>
            <li>Ensure MySQL is running</li>
            <li>Verify database credentials in config/database.php</li>
            <li>Check if database 'water_supply' exists</li>
        </ul>
        <p style='font-size: 12px; color: #666;'>Error: {$conn->connect_error}</p>
    </div>
    ");
}

// Set character set to UTF8
$conn->set_charset("utf8mb4");

// Enable error reporting for development
if (php_sapi_name() !== 'cli') {
    if (!isset($_SESSION)) {
        session_start();
    }
}
