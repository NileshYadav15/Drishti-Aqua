<?php
// backend/controllers/submit_feedback_process.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../frontend/user/login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libs/helpers.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['user_id'];
    $orderId = (int)($_POST['order_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 5);
    $comment = sanitize_input($_POST['comment'] ?? '');

    // Validate rating
    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }

    // 1. Check if the order has already been rated
    $stmtCheck = $conn->prepare("SELECT id FROM feedbacks WHERE order_id = ?");
    $stmtCheck->bind_param("i", $orderId);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result();
    
    if ($resCheck->num_rows > 0) {
        header("Location: ../../frontend/user/profile.php?msg=already_rated");
        exit();
    }

    // 2. Fetch User Name and Email
    $stmtUser = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
    $stmtUser->bind_param("i", $userId);
    $stmtUser->execute();
    $userRes = $stmtUser->get_result()->fetch_assoc();

    $name = $userRes['name'] ?? 'User';
    $email = $userRes['email'] ?? '';

    // 3. Insert Feedback
    $stmtInsert = $conn->prepare("INSERT INTO feedbacks (name, email, user_id, order_id, rating, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmtInsert->bind_param("ssiiis", $name, $email, $userId, $orderId, $rating, $comment);

    if ($stmtInsert->execute()) {
        header("Location: ../../frontend/user/profile.php?msg=feedback_saved");
        exit();
    } else {
        $_SESSION['profile_error'] = "Failed to submit feedback: " . $conn->error;
        header("Location: ../../frontend/user/profile.php");
        exit();
    }
} else {
    header("Location: ../../frontend/user/profile.php");
    exit();
}
?>
