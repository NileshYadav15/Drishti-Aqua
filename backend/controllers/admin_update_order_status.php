<?php
// backend/controllers/admin_update_order_status.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/admin_auth.php';

if (!is_admin_logged_in()) {
    header("Location: ../../admin/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    $allowedStatuses = ['Pending', 'Scheduled', 'Processing', 'Delivered', 'Cancelled'];

    if (!in_array($status, $allowedStatuses)) {
        $_SESSION['admin_error'] = "Invalid status selected.";
        header("Location: ../../admin/orders.php");
        exit();
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);

    if ($stmt->execute()) {
        $_SESSION['admin_success'] = "Order #{$orderId} status updated to {$status}.";
    } else {
        $_SESSION['admin_error'] = "Failed to update order status: " . $conn->error;
    }

    header("Location: ../../admin/orders.php");
    exit();
} else {
    header("Location: ../../admin/orders.php");
    exit();
}
?>
