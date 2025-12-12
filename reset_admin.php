<?php
require_once 'database.php';
require_once 'init_database.php';

$message = "";
$success = false;

// Default values - आप इन्हें change कर सकते हैं
$new_email = "admin@learnhub.com";
$new_password = "Admin@123";
$new_name = "Admin User";

// If form is submitted, use those values
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_email = trim($_POST['email'] ?? '');
    $new_password = $_POST['password'] ?? '';
    $new_name = trim($_POST['name'] ?? 'Admin User');
    
    if (!empty($new_email) && !empty($new_password)) {
        try {
            $conn = getDBConnection();
            
            // Delete all existing admin users
            $deleteQuery = "DELETE FROM admins";
            $conn->query($deleteQuery);
            $deletedCount = $conn->affected_rows;
            
            // Create new admin user (plain text password)
            $insertQuery = "INSERT INTO admins (email, password, name) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param("sss", $new_email, $new_password, $new_name);
            
            if ($stmt->execute()) {
                $message = "Success! Admin user reset successfully.\n\n";
                $message .= "Deleted: $deletedCount admin user(s)\n";
                $message .= "Created new admin:\n";
                $message .= "Email: $new_email\n";
                $message .= "Password: $new_password\n";
                $message .= "Name: $new_name";
                $success = true;
            } else {
                $message = "Error creating new admin: " . $conn->error;
            }
            
            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please provide both email and password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #333;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            white-space: pre-line;
            font-size: 14px;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #ffeaa7;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Reset Admin User</h1>
        <p class="subtitle">Delete existing admin and create a new one</p>
        
        <div class="warning">
            ⚠️ Warning: This will delete ALL existing admin users and create a new one.
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">New Admin Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($new_email); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">New Admin Password:</label>
                <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($new_password); ?>" required>
            </div>

            <div class="form-group">
                <label for="name">Admin Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($new_name); ?>" required>
            </div>

            <button type="submit">Reset Admin User</button>
        </form>

        <a href="login.php" class="back-link">← Back to Login</a>
    </div>
</body>
</html>

