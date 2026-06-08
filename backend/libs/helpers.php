<?php
/**
 * Helper Functions for Drishti Aqua
 * Reusable utility functions across the application
 */

/**
 * Sanitize input to prevent XSS attacks
 */
function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (basic)
 */
function is_valid_phone($phone) {
    return preg_match('/^[0-9]{10}$/', preg_replace('/[^0-9]/', '', $phone));
}

/**
 * Generate OTP (One Time Password)
 */
function generate_otp($length = 6) {
    return rand(pow(10, $length - 1), pow(10, $length) - 1);
}

/**
 * Redirect with session message
 */
function redirect_with_message($url, $message_type, $message) {
    $_SESSION[$message_type] = $message;
    header("Location: " . $url);
    exit();
}

/**
 * Check if user is logged in
 */
function is_user_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Ensure user is logged in, redirect if not
 */
function require_login() {
    if (!is_user_logged_in()) {
        header("Location: ../../frontend/user/login.php");
        exit();
    }
}

/**
 * Format date to readable format
 */
function format_date($date_string, $format = 'd M Y') {
    if (empty($date_string)) return 'N/A';
    return date($format, strtotime($date_string));
}

/**
 * Format currency for display
 */
function format_currency($amount, $currency = '₹') {
    return $currency . ' ' . number_format($amount, 2);
}

/**
 * Get status badge CSS class
 */
function get_status_badge_class($status) {
    $status = strtolower(trim($status));
    
    $badges = [
        'delivered' => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200',
        'completed' => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200',
        'cancelled' => 'bg-rose-100 text-rose-700 ring-1 ring-rose-200',
        'failed' => 'bg-rose-100 text-rose-700 ring-1 ring-rose-200',
        'scheduled' => 'bg-purple-100 text-purple-700 ring-1 ring-purple-200',
        'pending' => 'bg-amber-100 text-amber-700 ring-1 ring-amber-200',
        'processing' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200',
    ];
    
    return $badges[$status] ?? $badges['pending'];
}

/**
 * Log activity for debugging
 */
function log_activity($message, $type = 'info') {
    $log_file = __DIR__ . '/../logs/activity.log';
    
    // Create logs directory if it doesn't exist
    if (!is_dir(__DIR__ . '/../logs')) {
        mkdir(__DIR__ . '/../logs', 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[{$timestamp}] [{$type}] {$message}\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

/**
 * Get user's full address
 */
function get_full_address($user) {
    $address_parts = [];
    
    $street = $user['street'] ?? '';
    $area = $user['area'] ?? '';
    $city = $user['city'] ?? '';
    $pincode = $user['pincode'] ?? '';

    if ($street !== 'Not Set' && $street !== '') $address_parts[] = $street;
    if ($area !== 'Not Set' && $area !== '') $address_parts[] = $area;
    if ($city !== 'Not Set' && $city !== '') $address_parts[] = $city;
    
    $addr_str = implode(', ', $address_parts);
    if ($pincode !== '000000' && $pincode !== '') {
        $addr_str .= ($addr_str ? ' - ' : '') . $pincode;
    }
    
    return $addr_str ?: 'Not Set';
}

/**
 * Calculate delivery status based on date
 */
function calculate_order_status($delivery_date, $current_status) {
    $today = date('Y-m-d');
    $delivery = date('Y-m-d', strtotime($delivery_date));
    
    if ($current_status === 'Delivered') return 'Delivered';
    if ($current_status === 'Cancelled') return 'Cancelled';
    
    if ($delivery > $today && $current_status === 'Pending') return 'Scheduled';
    if ($delivery <= $today && $current_status === 'Pending') return 'Processing';
    
    return $current_status;
}

/**
 * Validate password strength
 */
function validate_password_strength($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain uppercase letter";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain lowercase letter";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain number";
    }
    
    return $errors;
}

/**
 * Get average rating from feedbacks
 */
function get_average_rating($ratings_array) {
    if (empty($ratings_array)) return 0;
    return number_format(array_sum($ratings_array) / count($ratings_array), 1);
}

/**
 * Render star rating HTML
 */
function render_star_rating($rating, $max = 5) {
    $html = '<div class="flex gap-1">';
    
    for ($i = 1; $i <= $max; $i++) {
        if ($i <= $rating) {
            $html .= '<i class="ph-fill ph-star text-yellow-400"></i>';
        } else {
            $html .= '<i class="ph ph-star text-gray-300"></i>';
        }
    }
    
    $html .= '</div>';
    return $html;
}
?>
