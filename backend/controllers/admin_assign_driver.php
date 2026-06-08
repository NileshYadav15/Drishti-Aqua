<?php
// backend/controllers/admin_assign_driver.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/admin_auth.php';

require_admin_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $driver_id = isset($_POST['driver_id']) && $_POST['driver_id'] !== '' ? (int)$_POST['driver_id'] : null;

    if ($order_id > 0) {
        $stmt = $conn->prepare("UPDATE orders SET driver_id = ? WHERE id = ?");
        $stmt->bind_param("ii", $driver_id, $order_id);
        if ($stmt->execute()) {
            $_SESSION['admin_success'] = "Driver assigned successfully!";
        } else {
            $_SESSION['admin_error'] = "Failed to assign driver: " . $conn->error;
        }
    } else {
        $_SESSION['admin_error'] = "Invalid order ID.";
    }
}

header("Location: ../../admin/orders.php");
exit();
?>
