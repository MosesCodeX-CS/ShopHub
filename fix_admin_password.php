<?php
/**
 * Admin Password Fix Script
 * This script will reset the admin password to "admin123"
 * Run this once, then delete this file
 */

require_once 'config/database.php';

$conn = getDBConnection();

// Generate correct password hash for "admin123"
$password = 'admin123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Update or insert admin user
$stmt = $conn->prepare("SELECT user_id FROM users WHERE username = 'admin'");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing admin
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $stmt->bind_param("s", $hashedPassword);
    $stmt->execute();
    echo "✓ Admin password updated successfully!<br>";
} else {
    // Insert new admin user
    $username = 'admin';
    $email = 'admin@ecommerce.com';
    $full_name = 'Admin User';
    $phone = '+254712345678';
    $address = 'Nairobi, Kenya';
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $email, $hashedPassword, $full_name, $phone, $address);
    $stmt->execute();
    echo "✓ Admin user created successfully!<br>";
}

echo "<br><strong>Admin Credentials:</strong><br>";
echo "Username: <code>admin</code><br>";
echo "Password: <code>admin123</code><br><br>";
echo "<a href='login.php'>Go to Login Page</a><br><br>";
echo "<small style='color: red;'>⚠️ DELETE THIS FILE (fix_admin_password.php) after use for security!</small>";

$conn->close();
?>
