<?php
// Database Configuration - MySQL
// IMPORTANT: This project uses MySQL, NOT SQLite

// Database credentials - Update these with your MySQL credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'pages');
define('DB_USER', 'root');  // Change this to your MySQL username
define('DB_PASS', '123456');      // Change this to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// Check if MySQLi extension is loaded
if (!extension_loaded('mysqli')) {
    die("FATAL ERROR: MySQLi extension is not loaded. Please enable mysqli extension in PHP configuration.");
}

// Create database connection - Returns MySQLi object
function getDBConnection() {
    // Double check MySQLi extension
    if (!extension_loaded('mysqli')) {
        throw new Exception("MySQLi extension is not available. Cannot connect to database.");
    }
    
    try {
        // Create MySQLi connection
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            // If database doesn't exist, try to create it
            if ($conn->connect_errno == 1049) {
                // Connect without database to create it
                $conn_temp = new mysqli(DB_HOST, DB_USER, DB_PASS);
                if ($conn_temp->connect_error) {
                    throw new Exception("Connection failed: " . $conn_temp->connect_error);
                }
                $conn_temp->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
                $conn_temp->close();
                
                // Now connect to the database
                $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                if ($conn->connect_error) {
                    throw new Exception("Connection failed: " . $conn->connect_error);
                }
            } else {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
        }
        
        // Set charset
        $conn->set_charset(DB_CHARSET);
        
        // Verify it's actually MySQLi object
        if (!($conn instanceof mysqli)) {
            throw new Exception("Database connection is not MySQLi. Invalid connection type.");
        }
        
        return $conn;
    } catch (Exception $e) {
        // Log error for debugging
        error_log("Database connection error: " . $e->getMessage());
        throw $e;
    }
}
?>
