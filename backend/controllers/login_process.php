<?php
// backend/controllers/login_process.php
session_start();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Secure Query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Password check
        if (password_verify($password, $user['password']) || $password == $user['password']) {
            // Direct Login successful!
            $_SESSION['user_id'] = $user['id'];
            header("Location: ../../frontend/user/profile.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Incorrect Password!";
            header("Location: ../../frontend/user/login.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Email not found!";
        header("Location: ../../frontend/user/login.php");
        exit();
    }
} else {
    header("Location: ../../frontend/user/login.php");
    exit();
}
?>