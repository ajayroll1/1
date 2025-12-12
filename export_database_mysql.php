<?php
/**
 * MySQL Database Export Script
 * Exports MySQL database to SQL file
 */

require_once 'database.php';

// Get Downloads folder path
$homePath = getenv('USERPROFILE') ?: getenv('HOME');
if (empty($homePath)) {
    $homePath = $_SERVER['USERPROFILE'] ?? $_SERVER['HOME'] ?? '';
}

if (empty($homePath)) {
    die("Error: Could not determine user home directory.\n");
}

$downloadsPath = $homePath . DIRECTORY_SEPARATOR . 'Downloads';

// Create Downloads folder if it doesn't exist
if (!is_dir($downloadsPath)) {
    if (!mkdir($downloadsPath, 0755, true)) {
        die("Error: Could not create Downloads folder at: $downloadsPath\n");
    }
}

function exportMySQLToSQL($conn, $outputPath) {
    // Start SQL file content
    $sqlContent = "-- MySQL Database Export\n";
    $sqlContent .= "-- Database: " . DB_NAME . "\n";
    $sqlContent .= "-- Export Date: " . date('Y-m-d H:i:s') . "\n\n";
    $sqlContent .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    $sqlContent .= "SET time_zone = \"+00:00\";\n\n";
    $sqlContent .= "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;\n";
    $sqlContent .= "USE `" . DB_NAME . "`;\n\n";
    
    // Get all tables
    $tables = array();
    $result = $conn->query("SHOW TABLES");
    
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }
    
    if (empty($tables)) {
        die("No tables found in database.\n");
    }
    
    // Export each table
    foreach ($tables as $table) {
        $sqlContent .= "\n-- --------------------------------------------------------\n";
        $sqlContent .= "-- Table structure for table `$table`\n";
        $sqlContent .= "-- --------------------------------------------------------\n\n";
        
        // Get CREATE TABLE statement
        $result = $conn->query("SHOW CREATE TABLE `$table`");
        $row = $result->fetch_array();
        
        if ($row && isset($row[1])) {
            $sqlContent .= "DROP TABLE IF EXISTS `$table`;\n";
            $sqlContent .= $row[1] . ";\n\n";
        }
        
        // Get table data
        $result = $conn->query("SELECT * FROM `$table`");
        
        $rowCount = 0;
        while ($row = $result->fetch_assoc()) {
            if ($rowCount == 0) {
                $sqlContent .= "-- Dumping data for table `$table`\n\n";
            }
            
            $keys = array_keys($row);
            $values = array_values($row);
            
            // Escape values for SQL
            $escapedValues = array();
            foreach ($values as $value) {
                if ($value === NULL) {
                    $escapedValues[] = 'NULL';
                } else {
                    // Escape single quotes and wrap in quotes
                    $escapedValue = $conn->real_escape_string($value);
                    $escapedValues[] = "'" . $escapedValue . "'";
                }
            }
            
            $sqlContent .= "INSERT INTO `$table` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $escapedValues) . ");\n";
            $rowCount++;
        }
        
        if ($rowCount > 0) {
            $sqlContent .= "\n";
        }
    }
    
    // Write to file
    if (file_put_contents($outputPath, $sqlContent) !== false) {
        return true;
    } else {
        return false;
    }
}

// Create filename with timestamp
$filename = 'mysql_export_' . DB_NAME . '_' . date('Y-m-d_H-i-s') . '.sql';
$outputPath = $downloadsPath . DIRECTORY_SEPARATOR . $filename;

// Export database
echo "<h2>MySQL Database Export</h2>";
echo "<pre>";

try {
    $conn = getDBConnection();
    
    if (exportMySQLToSQL($conn, $outputPath)) {
        echo "✓ Database exported successfully!\n";
        echo "File saved to: " . $outputPath . "\n";
        echo "File size: " . number_format(filesize($outputPath) / 1024, 2) . " KB\n";
        echo "\n";
        echo "<a href='file:///" . str_replace('\\', '/', $outputPath) . "'>Open File</a>\n";
    } else {
        echo "✗ Error: Failed to export database.\n";
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>

