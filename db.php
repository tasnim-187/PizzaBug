<?php
// DB config
$host = 'localhost';
$dbname = 'pizzabug_db';
$username = 'root';
$password = '';

try {
    // PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // throw exceptions on error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // default fetch mode: assoc array
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // exit if connection failed
    die("Database Connection Failed: " . $e->getMessage());
}

// start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
