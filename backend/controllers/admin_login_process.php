<?php
// backend/controllers/admin_login_process.php
// Admin Login Handler

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Prepare secure query
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $admin['password']) || $password == $admin['password']) {
            // Login successful
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            
            // Log admin activity
            $ip = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $log_stmt = $conn->prepare("INSERT INTO admin_sessions (user_id, session_token, ip_address, user_agent) VALUES (?, ?, ?, ?)");
            $session_token = bin2hex(random_bytes(32));
            $log_stmt->bind_param("isss", $admin['id'], $session_token, $ip, $user_agent);
            $log_stmt->execute();
            
            header("Location: ../../admin/index.php");
            exit();
        } else {
            $_SESSION['admin_error'] = "Invalid credentials!";
            header("Location: ../../admin/login.php");
            exit();
        }
    } else {
        $_SESSION['admin_error'] = "Admin account not found!";
        header("Location: ../../admin/login.php");
        exit();
    }
} else {
    header("Location: ../../admin/login.php");
    exit();
}
?>
