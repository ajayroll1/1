<?php
// Database Initialization - Run this once to setup database and tables
require_once 'database.php';

// Initialize database tables
function initDatabase() {
    try {
        // Check MySQLi extension first
        if (!extension_loaded('mysqli')) {
            throw new Exception("MySQLi extension is not loaded. Cannot initialize database.");
        }
        
        // Connect to MySQL database
        $conn = getDBConnection();
        
        // Verify connection is MySQLi
        if (!($conn instanceof mysqli)) {
            throw new Exception("Invalid database connection. Expected MySQLi, got: " . get_class($conn));
        }
        
        // Create admin table
        $sql = "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            name VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error creating admins table: " . $conn->error);
        }
        
        // Create certificates table
        $sql = "CREATE TABLE IF NOT EXISTS certificates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            certificate_id VARCHAR(50) UNIQUE NOT NULL,
            student_name VARCHAR(255) NOT NULL,
            student_email VARCHAR(255) NOT NULL,
            student_phone VARCHAR(20) NOT NULL,
            course_name VARCHAR(255) NOT NULL,
            starting_date DATE NOT NULL,
            completion_date DATE NOT NULL,
            issue_date DATE NOT NULL,
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error creating certificates table: " . $conn->error);
        }
        
        // Check if columns exist and add if needed (MySQL supports ALTER TABLE ADD COLUMN IF NOT EXISTS in newer versions)
        // For compatibility, we'll check by trying to query the column
        $columns_to_check = [
            'student_email' => "ALTER TABLE certificates ADD COLUMN student_email VARCHAR(255) NOT NULL DEFAULT ''",
            'student_phone' => "ALTER TABLE certificates ADD COLUMN student_phone VARCHAR(20) NOT NULL DEFAULT ''",
            'starting_date' => "ALTER TABLE certificates ADD COLUMN starting_date DATE NOT NULL DEFAULT (CURRENT_DATE)"
        ];
        
        foreach ($columns_to_check as $column => $alter_sql) {
            $check_result = $conn->query("SHOW COLUMNS FROM certificates LIKE '$column'");
            if ($check_result->num_rows == 0) {
                if (!$conn->query($alter_sql)) {
                    // Ignore error if column already exists or other issue
                    error_log("Warning: Could not add column $column: " . $conn->error);
                }
            }
        }
        
        // Insert default admin if not exists
        $checkAdmin = "SELECT COUNT(*) as count FROM admins WHERE email = 'admin@learnhub.com'";
        $result = $conn->query($checkAdmin);
        $row = $result->fetch_assoc();
        
        if ($row['count'] == 0) {
            $defaultPassword = 'Admin@123'; // Plain text password
            $stmt = $conn->prepare("INSERT INTO admins (email, password, name) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", 'admin@learnhub.com', $defaultPassword, 'Admin User');
            
            if (!$stmt->execute()) {
                throw new Exception("Error inserting default admin: " . $stmt->error);
            }
            $stmt->close();
        }
        
        $conn->close();
        return true;
    } catch (Exception $e) {
        error_log("Database initialization error: " . $e->getMessage());
        return false;
    }
}

// Auto-initialize on first load (only if session is started)
if (session_status() === PHP_SESSION_ACTIVE && !isset($_SESSION['db_initialized'])) {
    try {
        initDatabase();
        $_SESSION['db_initialized'] = true;
    } catch (Exception $e) {
        // Silently fail if database initialization fails
        // User can manually create database if needed
        error_log("Auto-initialization failed: " . $e->getMessage());
    }
}
?>
