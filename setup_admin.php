<?php
require_once 'includes/db_connect.php';

// 1. Create the admins table
$pdo->exec("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
)");

// 2. Set up the default credentials
$username = 'amirtha';
$password = 'aquarium123'; // The plain text password

// 3. Encrypt the password using PHP's ultra-secure bcrypt algorithm
$hash = password_hash($password, PASSWORD_DEFAULT);

// 4. Save it to the database (IGNORE means it won't crash if it already exists)
$stmt = $pdo->prepare("INSERT IGNORE INTO admins (username, password_hash) VALUES (?, ?)");
$stmt->execute([$username, $hash]);

echo "<h2>✅ Admin Setup Complete!</h2>";
echo "<p>Your secure table is ready.</p>";
echo "<p><strong>Username:</strong> amirtha</p>";
echo "<p><strong>Password:</strong> aquarium123</p>";
echo "<p style='color:red;'>⚠️ IMPORTANT: Delete this setup_admin.php file after you test the login!</p>";
?>