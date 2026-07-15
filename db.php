<?php
// db configuration
$host = 'localhost';
$dbname = 'pizzabug_db';
$username = 'root';
$password = '';

try {
    // pdo connection setup
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // error mode setting
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // fetch associative arrays by default
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // database connection failure exit
    die("Database Connection Failed: " . $e->getMessage());
}

// start session if not active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
