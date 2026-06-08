<?php
// backend/controllers/place_order_process.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../frontend/user/login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libs/helpers.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['user_id'];
    
    // Check if user exists in the database (to prevent foreign key errors if database was reset)
    $stmtCheck = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmtCheck->bind_param("i", $userId);
    $stmtCheck->execute();
    if ($stmtCheck->get_result()->num_rows === 0) {
        session_unset();
        session_destroy();
        header("Location: ../../frontend/user/login.php");
        exit();
    }
    $orderType = $_POST['order_type'] ?? 'jar';
    $deliveryDate = $_POST['delivery_date'] ?? date('Y-m-d');
    $timeSlot = $_POST['time_slot'] ?? '';
    $paymentMode = $_POST['payment_mode'] ?? 'Cash on Delivery';
    if ($paymentMode === 'UPI / Online Payment' && !empty($_POST['razorpay_payment_id'])) {
        $paymentMode = 'Online Payment (Paid: ' . sanitize_input($_POST['razorpay_payment_id']) . ')';
    }
    
    // Address Fields
    $street = sanitize_input($_POST['street'] ?? '');
    $area = sanitize_input($_POST['area'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $pincode = sanitize_input($_POST['pincode'] ?? '');

    // 1. Update User's Profile Address
    $stmtUpdateAddr = $conn->prepare("UPDATE users SET street = ?, area = ?, city = ?, pincode = ? WHERE id = ?");
    $stmtUpdateAddr->bind_param("ssssi", $street, $area, $city, $pincode, $userId);
    $stmtUpdateAddr->execute();

    // 2. Determine Item Name, Quantity, and Price
    $itemName = "";
    $quantity = 1;
    $totalPrice = 0.00;

    // Fetch prices from settings
    $jarPrice = 60.00;
    $tankerPrice = 1.00;

    $settingsRes = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('jar_price', 'tanker_price')");
    if ($settingsRes) {
        while ($row = $settingsRes->fetch_assoc()) {
            if ($row['setting_key'] === 'jar_price') {
                $jarPrice = (float)$row['setting_value'];
            } elseif ($row['setting_key'] === 'tanker_price') {
                $tankerPrice = (float)$row['setting_value'];
            }
        }
    }

    if ($orderType === 'jar') {
        $quantity = (int)($_POST['quantity'] ?? 1);
        if ($quantity < 1) $quantity = 1;
        $itemName = "20L Premium Water Jar";
        $totalPrice = $quantity * $jarPrice;
    } else {
        $tankerSize = (int)($_POST['tanker_size'] ?? 2000);
        $itemName = "Water Tanker (" . $tankerSize . "L)";
        $quantity = 1;
        $totalPrice = $tankerSize * $tankerPrice;
    }

    // 3. Auto-assign Order to online driver with least workload
    $driverId = null;
    $driverQuery = "
        SELECT d.id, COUNT(o.id) as active_orders_count
        FROM drivers d
        LEFT JOIN orders o ON d.id = o.driver_id AND o.status IN ('Pending', 'Processing', 'Scheduled')
        WHERE d.is_online = 1
        GROUP BY d.id
        ORDER BY active_orders_count ASC
        LIMIT 1
    ";
    $driverRes = $conn->query($driverQuery);
    if ($driverRes && $driverRes->num_rows > 0) {
        $driverRow = $driverRes->fetch_assoc();
        $driverId = (int)$driverRow['id'];
    }

    // 4. Insert Order
    $stmtInsert = $conn->prepare("INSERT INTO orders (user_id, driver_id, item_name, quantity, returned_jars, status, delivery_date, total_price, payment_mode) VALUES (?, ?, ?, ?, 0, 'Pending', ?, ?, ?)");
    $status = "Pending";
    $stmtInsert->bind_param("iiisiiss", $userId, $driverId, $itemName, $quantity, $deliveryDate, $totalPrice, $paymentMode);
    
    if ($stmtInsert->execute()) {
        header("Location: ../../frontend/user/profile.php?msg=order_placed");
        exit();
    } else {
        $_SESSION['order_error'] = "Failed to place order: " . $conn->error;
        header("Location: ../../frontend/user/order_" . $orderType . ".php");
        exit();
    }
} else {
    header("Location: ../../frontend/user/profile.php");
    exit();
}
?>
