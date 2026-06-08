<?php
// backend/controllers/admin_feedbacks_controller.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$feedbacks = [];

// Fetch all feedbacks
$query = "
    SELECT 
        f.id,
        f.name,
        f.email,
        f.rating,
        f.message,
        f.created_at
    FROM feedbacks f
    ORDER BY f.created_at DESC
";

$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $feedbacks[] = $row;
    }
}
?>
