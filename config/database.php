<?php
// Database configuration
define('DB_HOST', 'sql305.infinityfree.com');
define('DB_PORT', 3306);
define('DB_USER', 'if0_42373134');
define('DB_PASS', 'Ixr0YtEZy31XSe');
define('DB_NAME', 'if0_42373134_businessmanagement');

// Create connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    } catch (mysqli_sql_exception $e) {
        die("Database connection error: " . $e->getMessage() . ".\nEnsure MySQL is running (start XAMPP/MariaDB) and credentials are correct.");
    }

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
