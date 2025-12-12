<?php
// Direct Admin Reset Script
// Run this file directly to reset admin user
require_once 'database.php';
require_once 'init_database.php';

// ============================================
// CONFIGURE YOUR NEW ADMIN CREDENTIALS HERE:
// ============================================
$new_email = "ajaymahto@gmail.com";
$new_password = "7992300726";
$new_name = "Admin User";
// ============================================

echo "<h2>Resetting Admin User...</h2>";

try {
    $conn = getDBConnection();
    
    // Delete all existing admin users
    $deleteQuery = "DELETE FROM admins";
    $conn->query($deleteQuery);
    $deletedCount = $conn->affected_rows;
    echo "<p>✓ Deleted $deletedCount admin user(s)</p>";
    
    // Create new admin user (plain text password)
    $insertQuery = "INSERT INTO admins (email, password, name) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("sss", $new_email, $new_password, $new_name);
    
    if ($stmt->execute()) {
        echo "<h3 style='color: green;'>✓ Success! Admin user reset successfully.</h3>";
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<strong>New Admin Credentials:</strong><br>";
        echo "Email: <strong>$new_email</strong><br>";
        echo "Password: <strong>$new_password</strong><br>";
        echo "Name: <strong>$new_name</strong>";
        echo "</div>";
        echo "<p><a href='login.php'>Go to Login Page</a></p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating new admin: " . $conn->error . "</p>";
    }
    
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>

