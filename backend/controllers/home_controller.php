<?php
// backend/controllers/home_controller.php
session_start();

// Database connection file ko link karna
require_once __DIR__ . '/../config/database.php';

// Fetch Top 3 Best Reviews (Rating 4 or 5)
$feed_res = $conn->query("SELECT * FROM feedbacks WHERE rating >= 4 ORDER BY id DESC LIMIT 3");
$reviews = [];
if($feed_res && $feed_res->num_rows > 0) {
    while($row = $feed_res->fetch_assoc()) {
        $reviews[] = $row;
    }
}

// Calculate Average Rating & Total Feedbacks for summary
$stats_res = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(id) as total_count FROM feedbacks");
$stats = $stats_res->fetch_assoc();
$avg_rating = $stats['avg_rating'] ? number_format($stats['avg_rating'], 1) : "0.0";
$total_feedbacks = $stats['total_count'] ? $stats['total_count'] : "0";

// Default dummy reviews incase database is empty (To keep design intact)
if(empty($reviews)) {
    $reviews = [
        ['customer_name' => 'Sarah Johnson', 'rating' => 5, 'comment' => 'The app makes booking so easy. The delivery guy was polite and helped set up the heavy bottles. Highly recommended!'],
        ['customer_name' => 'Michael Chen', 'rating' => 5, 'comment' => 'We order a tanker for our apartment complex every week. Drishti Aqua has never missed a slot. Very reliable service.'],
        ['customer_name' => 'Priya Patel', 'rating' => 4, 'comment' => 'Water tastes great and the bottles are always clean. Best service in the city by far. The express delivery is a lifesaver.']
    ];
}
?>