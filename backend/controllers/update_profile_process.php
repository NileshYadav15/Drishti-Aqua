<?php
// backend/controllers/update_profile_process.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../frontend/user/login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libs/helpers.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['user_id'];
    
    // Sanitize parameters
    $name = sanitize_input($_POST['name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $street = sanitize_input($_POST['street'] ?? '');
    $area = sanitize_input($_POST['area'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $pincode = sanitize_input($_POST['pincode'] ?? '');

    // Validate name and phone
    if (empty($name)) {
        $_SESSION['profile_error'] = "Name cannot be empty.";
        header("Location: ../../frontend/user/profile.php");
        exit();
    }

    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, street = ?, area = ?, city = ?, pincode = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $name, $phone, $street, $area, $city, $pincode, $userId);
    
    if ($stmt->execute()) {
        header("Location: ../../frontend/user/profile.php?msg=profile_updated");
        exit();
    } else {
        $_SESSION['profile_error'] = "Failed to update profile: " . $conn->error;
        header("Location: ../../frontend/user/profile.php");
        exit();
    }
} else {
    header("Location: ../../frontend/user/profile.php");
    exit();
}
?>
