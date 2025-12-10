<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shoply_db');

// Create database connection
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                // Don't die - return null so we can handle gracefully
                return null;
            }
            
            $conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            // Return null instead of dying
            return null;
        }
    }
    
    return $conn;
}

// Close database connection
function closeDBConnection() {
    $conn = getDBConnection();
    if ($conn) {
        $conn->close();
    }
}
?>

