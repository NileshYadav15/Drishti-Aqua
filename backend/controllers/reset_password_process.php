<?php
// backend/controllers/reset_password_process.php
session_start();

require_once __DIR__ . '/../config/database.php';

// Check if user came from OTP verification step
if (!isset($_SESSION['otp_email'])) {
    header("Location: ../../frontend/user/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $email = $_SESSION['otp_email'];

    if ($new_password === $confirm_password) {
        // Secure password hashing
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update database
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);
        
        if ($stmt->execute()) {
            // Success hone par session saaf karo aur login par bhejo
            unset($_SESSION['otp_email']);
            $_SESSION['login_error'] = "Password reset successful! Please login with new password."; 
            header("Location: ../../frontend/user/login.php");
            exit();
        } else {
            $_SESSION['reset_error'] = "Database error. Please try again.";
            header("Location: ../../frontend/user/reset_password.php");
            exit();
        }
    } else {
        $_SESSION['reset_error'] = "Passwords do not match!";
        header("Location: ../../frontend/user/reset_password.php");
        exit();
    }
}
?>