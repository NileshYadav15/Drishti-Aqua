<?php
// Script to create admin user - Simple version
require_once 'backend/config/database.php';

$adminEmail = 'admin@drishtiaqua.local';
$adminPassword = 'Admin@1234';
$adminName = 'Admin User';

// Hash password
$hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);

// Direct insert - table must exist
$query = "INSERT IGNORE INTO admins (name, email, password, role) VALUES ('$adminName', '$adminEmail', '$hashedPassword', 'admin')";

if ($conn->query($query)) {
    echo "✓ Admin setup complete!\n";
    echo "Email: $adminEmail\n";
    echo "Password: $adminPassword\n";
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
