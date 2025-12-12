<?php
/**
 * SQLite Database Export Script
 * Exports SQLite database to SQL file and saves to Downloads folder
 */

// SQLite database file path - Change this to your SQLite database path
$sqliteDbPath = 'database.sqlite'; // Update this path to your SQLite database file

// Check if SQLite extension is available
if (!extension_loaded('sqlite3') && !extension_loaded('pdo_sqlite')) {
    die("Error: SQLite extension is not loaded. Please enable sqlite3 or pdo_sqlite extension in PHP.\n");
}

function exportSQLiteToSQL($dbPath, $outputPath) {
    // Check if database file exists
    if (!file_exists($dbPath)) {
        die("Error: SQLite database file not found at: $dbPath\n");
    }
    
    try {
        // Connect to SQLite database
        $db = new SQLite3($dbPath);
        
        // Start SQL file content
        $sqlContent = "-- SQLite Database Export\n";
        $sqlContent .= "-- Database: " . basename($dbPath) . "\n";
        $sqlContent .= "-- Export Date: " . date('Y-m-d H:i:s') . "\n\n";
        $sqlContent .= "BEGIN TRANSACTION;\n\n";
        
        // Get all tables
        $tables = array();
        $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $tables[] = $row['name'];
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
            $result = $db->query("SELECT sql FROM sqlite_master WHERE type='table' AND name='$table'");
            $row = $result->fetchArray(SQLITE3_ASSOC);
            
            if ($row && isset($row['sql'])) {
                $sqlContent .= "DROP TABLE IF EXISTS `$table`;\n";
                $sqlContent .= $row['sql'] . ";\n\n";
            }
            
            // Get table data
            $result = $db->query("SELECT * FROM `$table`");
            
            if ($result) {
                $rowCount = 0;
                while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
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
                            $escapedValue = str_replace("'", "''", $value);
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
        }
        
        $sqlContent .= "\nCOMMIT;\n";
        
        $db->close();
        
        // Write to file
        if (file_put_contents($outputPath, $sqlContent) !== false) {
            return true;
        } else {
            return false;
        }
        
    } catch (Exception $e) {
        die("Error: " . $e->getMessage() . "\n");
    }
}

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

// Create filename with timestamp
$dbName = pathinfo($sqliteDbPath, PATHINFO_FILENAME);
$filename = 'sqlite_export_' . $dbName . '_' . date('Y-m-d_H-i-s') . '.sql';
$outputPath = $downloadsPath . DIRECTORY_SEPARATOR . $filename;

// Check if database path is provided as command line argument
if (isset($argv[1]) && !empty($argv[1])) {
    $sqliteDbPath = $argv[1];
}

// Export database
echo "Exporting SQLite database...\n";
echo "Database: $sqliteDbPath\n";
echo "Output: $outputPath\n\n";

if (exportSQLiteToSQL($sqliteDbPath, $outputPath)) {
    echo "✓ Database exported successfully!\n";
    echo "File saved to: $outputPath\n";
    echo "File size: " . number_format(filesize($outputPath) / 1024, 2) . " KB\n";
} else {
    echo "✗ Error: Failed to export database.\n";
}
?>




