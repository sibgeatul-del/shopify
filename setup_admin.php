<?php
/**
 * Setup script to create/update admin user
 * Run this once after database setup to ensure admin account exists
 * Usage: php setup_admin.php
 */

require_once __DIR__ . '/config/database.php';

$email = 'admin@shoply.com';
$password = 'admin123'; // Change this to your desired password
$name = 'Admin User';

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$conn = getDBConnection();

// Check if admin exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND role = 'admin'");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if ($result->num_rows > 0) {
    // Update existing admin
    $stmt = $conn->prepare("UPDATE users SET password = ?, name = ? WHERE email = ? AND role = 'admin'");
    $stmt->bind_param("sss", $hashedPassword, $name, $email);
    if ($stmt->execute()) {
        echo "Admin password updated successfully!\n";
        echo "Email: $email\n";
        echo "Password: $password\n";
    } else {
        echo "Error updating admin: " . $conn->error . "\n";
    }
    $stmt->close();
} else {
    // Create new admin
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, verified) VALUES (?, ?, ?, 'admin', 1)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    if ($stmt->execute()) {
        echo "Admin user created successfully!\n";
        echo "Email: $email\n";
        echo "Password: $password\n";
    } else {
        echo "Error creating admin: " . $conn->error . "\n";
    }
    $stmt->close();
}

$conn->close();
?>

