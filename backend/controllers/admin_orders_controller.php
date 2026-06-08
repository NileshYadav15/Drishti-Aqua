<?php
// backend/controllers/admin_orders_controller.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$orders = [];

// Fetch all orders with customer and item details
$query = "
    SELECT 
        o.id, 
        u.name, 
        o.item_name, 
        o.quantity, 
        o.status, 
        o.created_at,
        o.driver_id,
        d.name as driver_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN drivers d ON o.driver_id = d.id
    ORDER BY o.created_at DESC
";

$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Fetch all drivers for manual assignment dropdown
$all_drivers = [];
$drivers_res = $conn->query("SELECT id, name, is_online FROM drivers ORDER BY name ASC");
if ($drivers_res) {
    while ($row = $drivers_res->fetch_assoc()) {
        $all_drivers[] = $row;
    }
}

?>
