<?php
/**
 * Add ABC Test Data
 * Creates one admin and one certificate with name "abc"
 */

require_once 'database.php';
require_once 'init_database.php';

echo "<h2>Adding ABC Test Data...</h2>";
echo "<pre style='background: #f5f5f5; padding: 20px; border-radius: 5px; font-family: monospace;'>";

try {
    $conn = getDBConnection();
    
    // ============================================
    // 1. Create Admin User with name "abc"
    // ============================================
    echo "1. Creating Admin User (name: abc)...\n";
    
    $admin_email = "abc@example.com";
    $admin_password = "abc123";
    $admin_name = "abc";
    
    // Insert admin
    $stmt = $conn->prepare("INSERT INTO admins (email, password, name) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $admin_email, $admin_password, $admin_name);
    
    if ($stmt->execute()) {
        echo "   ✓ Admin created successfully!\n";
        echo "      ID: " . $conn->insert_id . "\n";
        echo "      Email: $admin_email\n";
        echo "      Password: $admin_password\n";
        echo "      Name: $admin_name\n";
    } else {
        if (strpos($conn->error, 'Duplicate entry') !== false) {
            echo "   ⚠ Admin already exists with email: $admin_email\n";
        } else {
            echo "   ✗ Error creating admin: " . $conn->error . "\n";
        }
    }
    $stmt->close();
    
    echo "\n";
    
    // ============================================
    // 2. Create Certificate with student name "abc"
    // ============================================
    echo "2. Creating Certificate (student name: abc)...\n";
    
    $certificate_id = 'CERT-' . strtoupper(uniqid());
    $student_name = "abc";
    $student_email = "abc@student.com";
    $student_phone = "+91 9999999999";
    $course_name = "ABC Course";
    $starting_date = date('Y-m-d', strtotime('-45 days'));
    $completion_date = date('Y-m-d', strtotime('-15 days'));
    $issue_date = date('Y-m-d', strtotime('-15 days'));
    $status = 'active';
    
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
        echo "      ID: " . $conn->insert_id . "\n";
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
    echo "✓ ABC Data Added Successfully!\n";
    echo "========================================\n\n";
    
    echo "<strong>New Admin Credentials:</strong>\n";
    echo "Email: $admin_email\n";
    echo "Password: $admin_password\n";
    echo "Name: $admin_name\n\n";
    
    echo "<strong>New Certificate Details:</strong>\n";
    echo "Certificate ID: $certificate_id\n";
    echo "Student Name: $student_name\n";
    echo "Course: $course_name\n";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "</pre>";
?>

