<?php
// backend/controllers/profile_controller.php

// SECURITY CHECK
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../frontend/user/login.php");
    exit();
}

// DATABASE CONNECTION
require_once __DIR__ . '/../config/database.php';

date_default_timezone_set('Asia/Kolkata');

$user_id = $_SESSION['user_id'];

// 1. FETCH USER DATA
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    session_unset();
    session_destroy();
    header("Location: ../../frontend/user/login.php");
    exit();
}

// Address Data variables (to be used in frontend)
$street = ($user['street'] === 'Not Set' || $user['street'] === null) ? '' : $user['street']; 
$area = ($user['area'] === 'Not Set' || $user['area'] === null) ? '' : $user['area'];
$city = ($user['city'] === 'Not Set' || $user['city'] === null) ? '' : $user['city'];
$pincode = ($user['pincode'] === '000000' || $user['pincode'] === null) ? '' : $user['pincode'];

// 2. FETCH JARS HOLDING COUNT
$stmt_jar = $conn->prepare("SELECT SUM(quantity) as del, SUM(IFNULL(returned_jars, 0)) as ret FROM orders WHERE user_id = ? AND item_name NOT LIKE '%Tanker%' AND status = 'Delivered'");
$stmt_jar->bind_param("i", $user_id);
$stmt_jar->execute();
$jar_query = $stmt_jar->get_result();
$jar_data = $jar_query->fetch_assoc();
$jars_holding = ((int)$jar_data['del']) - ((int)$jar_data['ret']);
if($jars_holding < 0) $jars_holding = 0; 

// 3. FETCH RECENT ORDERS & AUTO-UPDATE STATUS
$orders = [];
$today = date('Y-m-d');
$order_check = $conn->query("SHOW TABLES LIKE 'orders'");

if($order_check && $order_check->num_rows > 0) {
    $stmt_orders = $conn->prepare("SELECT o.*, f.id as feedback_id FROM orders o LEFT JOIN feedbacks f ON o.id = f.order_id WHERE o.user_id = ? ORDER BY o.id DESC LIMIT 5");
    $stmt_orders->bind_param("i", $user_id);
    $stmt_orders->execute();
    $order_result = $stmt_orders->get_result();
    
    if ($order_result) {
        while($row = $order_result->fetch_assoc()) {
            $deliveryDate = date('Y-m-d', strtotime($row['delivery_date'] ?? $row['created_at']));
            
            if ($row['status'] == 'Pending' && strtotime($deliveryDate) > strtotime($today)) {
                $row['status'] = 'Scheduled'; 
                $conn->query("UPDATE orders SET status='Scheduled' WHERE id=".$row['id']);
            }
            $orders[] = $row;
        }
    }
}

// Helper Function for Status Colors (To be used in frontend)
function getStatusClass($status) {
    $s = strtolower(trim($status));
    if ($s == 'delivered' || $s == 'completed') return 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200';
    if ($s == 'cancelled' || $s == 'failed') return 'bg-rose-100 text-rose-700 ring-1 ring-rose-200';
    if ($s == 'scheduled') return 'bg-purple-100 text-purple-700 ring-1 ring-purple-200';
    if (strpos($s, 'out for delivery') !== false) return 'bg-orange-100 text-orange-700 ring-1 ring-orange-200';
    if (strpos($s, 'processing') !== false) return 'bg-blue-100 text-blue-700 ring-1 ring-blue-200';
    return 'bg-amber-100 text-amber-700 ring-1 ring-amber-200';
}
?>