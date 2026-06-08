<?php
// backend/controllers/admin_dashboard_controller.php
// Admin Dashboard Data

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../admin/login.php");
    exit();
}

// Initialize variables
$total_users = 0;
$total_orders = 0;
$pending_orders = 0;
$avg_rating = 0;
$new_users_today = 0;
$orders_today = 0;
$in_progress = 0;
$reviews_this_month = 0;
$recent_orders = [];
$online_drivers = 0;
$total_drivers = 0;
$online_staff = 0;
$total_staff = 0;

// Online Drivers Count
$res = $conn->query("SELECT COUNT(*) as count FROM drivers WHERE is_online = 1");
if ($res) { $online_drivers = $res->fetch_assoc()['count']; }
$res = $conn->query("SELECT COUNT(*) as count FROM drivers");
if ($res) { $total_drivers = $res->fetch_assoc()['count']; }

// Online Staff / Delivery Partners Count
$res = $conn->query("SELECT COUNT(*) as count FROM staff WHERE is_online = 1");
if ($res) { $online_staff = $res->fetch_assoc()['count']; }
$res = $conn->query("SELECT COUNT(*) as count FROM staff");
if ($res) { $total_staff = $res->fetch_assoc()['count']; }


// Total Users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    $total_users = $row['count'];
}

// Total Orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders");
if ($result) {
    $row = $result->fetch_assoc();
    $total_orders = $row['count'];
}

// Pending Orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status IN ('Pending', 'Processing')");
if ($result) {
    $row = $result->fetch_assoc();
    $pending_orders = $row['count'];
}

// Average Rating
$result = $conn->query("SELECT AVG(rating) as avg_rating FROM feedbacks");
if ($result) {
    $row = $result->fetch_assoc();
    $avg_rating = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
}

// New Users Today
$today = date('Y-m-d');
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = '$today'");
if ($result) {
    $row = $result->fetch_assoc();
    $new_users_today = $row['count'];
}

// Orders Today
$result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = '$today'");
if ($result) {
    $row = $result->fetch_assoc();
    $orders_today = $row['count'];
}

// In Progress Orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'Processing'");
if ($result) {
    $row = $result->fetch_assoc();
    $in_progress = $row['count'];
}

// Reviews This Month
$current_month = date('Y-m');
$result = $conn->query("SELECT COUNT(*) as count FROM feedbacks WHERE DATE_FORMAT(created_at, '%Y-%m') = '$current_month'");
if ($result) {
    $row = $result->fetch_assoc();
    $reviews_this_month = $row['count'];
}

// Recent Orders with User Info
$query = "
    SELECT o.id, o.user_id, o.status, o.created_at, u.name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5
";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}
?>
