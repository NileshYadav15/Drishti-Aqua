<?php
// backend/controllers/verify_otp_process.php
session_start();

// Database connection
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['otp'])) {
    header("Location: ../../frontend/user/login.php");
    exit();
}

$action = $_GET['action'] ?? 'register';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = $_POST['otp'];

    if ($entered_otp == $_SESSION['otp']) {
        if ($action == 'register') {
            $u = $_SESSION['temp_user'];
            $stmt = $conn->prepare("INSERT INTO users (name, phone, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $u['name'], $u['phone'], $u['email'], $u['password']);
            $stmt->execute();
            $_SESSION['user_id'] = $conn->insert_id;

            unset($_SESSION['otp']);
            unset($_SESSION['otp_email']);
            unset($_SESSION['temp_user']);

            // Success ke baad profile page par auto-redirect
            header("Location: ../../frontend/user/profile.php");
            exit();

        } elseif ($action == 'forgot') {
            unset($_SESSION['otp']);
            // OTP sahi hone par yahan se browser ko reset_password.php par bheja jata hai
            header("Location: ../../frontend/user/reset_password.php");
            exit();
        }
    } else {
        $_SESSION['otp_error'] = "Invalid OTP! Please try again.";
        header("Location: ../../frontend/user/verify_otp.php?action=" . $action);
        exit();
    }
} else {
    header("Location: ../../frontend/user/verify_otp.php?action=" . $action);
    exit();
}
?>