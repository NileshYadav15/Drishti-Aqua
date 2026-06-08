<?php
// backend/controllers/admin_delete_feedback.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/admin_auth.php';

if (!is_admin_logged_in()) {
    header("Location: ../../admin/login.php");
    exit();
}

$feedbackId = (int)($_GET['id'] ?? 0);

if ($feedbackId > 0) {
    $stmt = $conn->prepare("DELETE FROM feedbacks WHERE id = ?");
    $stmt->bind_param("i", $feedbackId);

    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Feedback deleted successfully.";
    } else {
        $_SESSION['admin_error'] = "Failed to delete feedback: " . $conn->error;
    }
} else {
    $_SESSION['admin_error'] = "Invalid feedback ID.";
}

header("Location: ../../admin/feedbacks.php");
exit();
?>
