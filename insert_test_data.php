<?php
/**
 * Insert Test Data Script
 * Creates one admin user and one certificate for testing
 */

require_once 'database.php';
require_once 'init_database.php';

echo "<h2>Inserting Test Data...</h2>";
echo "<pre style='background: #f5f5f5; padding: 20px; border-radius: 5px; font-family: monospace;'>";

try {
    $conn = getDBConnection();
    
    // ============================================
    // 1. Create Admin User
    // ============================================
    echo "1. Creating Admin User...\n";
    
    $admin_email = "ajaymahto@gmail.com";
    $admin_password = "7992300726";
    $admin_name = "Ajay Mahto";
    
    // Check if admin already exists
    $check_stmt = $conn->prepare("SELECT id FROM admins WHERE email = ?");
    $check_stmt->bind_param("s", $admin_email);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "   ⚠ Admin already exists with email: $admin_email\n";
        echo "   → Skipping admin creation\n";
    } else {
        // Insert admin
        $stmt = $conn->prepare("INSERT INTO admins (email, password, name) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $admin_email, $admin_password, $admin_name);
        
        if ($stmt->execute()) {
            echo "   ✓ Admin created successfully!\n";
            echo "      Email: $admin_email\n";
            echo "      Password: $admin_password\n";
            echo "      Name: $admin_name\n";
        } else {
            echo "   ✗ Error creating admin: " . $conn->error . "\n";
        }
        $stmt->close();
    }
    $check_stmt->close();
    
    echo "\n";
    
    // ============================================
    // 2. Create Certificate
    // ============================================
    echo "2. Creating Certificate...\n";
    
    $certificate_id = 'CERT-' . strtoupper(uniqid());
    $student_name = "Rajesh Kumar";
    $student_email = "rajesh.kumar@example.com";
    $student_phone = "+91 9876543210";
    $course_name = "Complete Web Development Bootcamp";
    $starting_date = date('Y-m-d', strtotime('-60 days'));
    $completion_date = date('Y-m-d', strtotime('-30 days'));
    $issue_date = date('Y-m-d', strtotime('-30 days'));
    $status = 'active';
    
    // Check if certificate ID already exists
    $check_cert = $conn->prepare("SELECT id FROM certificates WHERE certificate_id = ?");
    $check_cert->bind_param("s", $certificate_id);
    $check_cert->execute();
    $cert_result = $check_cert->get_result();
    
    if ($cert_result->num_rows > 0) {
        // If exists, use a new ID
        $certificate_id = 'CERT-TEST-' . strtoupper(uniqid());
    }
    $check_cert->close();
    
    // Insert certificate
    $stmt = $conn->prepare("INSERT INTO certificates (certificate_id, student_name, student_email, student_phone, course_name, starting_date, completion_date, issue_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", 
        $certificate_id, 
        $student_name, 
        $student_email, 
        $student_phone, 
        $course_name, 
        $starting_date, 
        $completion_date, 
        $issue_date, 
        $status
    );
    
    if ($stmt->execute()) {
        echo "   ✓ Certificate created successfully!\n";
        echo "      Certificate ID: $certificate_id\n";
        echo "      Student Name: $student_name\n";
        echo "      Student Email: $student_email\n";
        echo "      Student Phone: $student_phone\n";
        echo "      Course Name: $course_name\n";
        echo "      Starting Date: " . date('F d, Y', strtotime($starting_date)) . "\n";
        echo "      Completion Date: " . date('F d, Y', strtotime($completion_date)) . "\n";
        echo "      Issue Date: " . date('F d, Y', strtotime($issue_date)) . "\n";
        echo "      Status: $status\n";
    } else {
        echo "   ✗ Error creating certificate: " . $conn->error . "\n";
    }
    $stmt->close();
    
    echo "\n";
    echo "========================================\n";
    echo "✓ Test Data Insertion Complete!\n";
    echo "========================================\n\n";
    
    echo "<strong>Login Credentials:</strong>\n";
    echo "URL: <a href='login.php'>login.php</a>\n";
    echo "Email: $admin_email\n";
    echo "Password: $admin_password\n\n";
    
    echo "<strong>Certificate Details:</strong>\n";
    echo "Certificate ID: $certificate_id\n";
    echo "View: <a href='view_certificate.php?id=$certificate_id'>view_certificate.php?id=$certificate_id</a>\n";
    echo "Verify: <a href='index.php'>index.php</a> (Enter Certificate ID: $certificate_id)\n";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "</pre>";
?>

