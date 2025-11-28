<?php
// Database and service configurations

// MySQL Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'guvi_app');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("MySQL Connection failed: " . $e->getMessage());
}

// Redis Configuration
$redis = new Redis();
try {
    $redis->connect('127.0.0.1', 6379);
} catch (Exception $e) {
    die("Redis Connection failed: " . $e->getMessage());
}

// MongoDB Configuration
// Assuming MongoDB PHP driver is installed
$mongoClient = new MongoDB\Driver\Manager("mongodb://localhost:27017");
$mongoDB = 'guvi_app'; // database name

// JWT Secret Key
define('JWT_SECRET', 'your-super-secret-jwt-key-change-in-production');
?>