<?php
// Fresh database setup, table creation, and seeding of test data
require_once 'backend/config/database.php';

// Drop old tables in reverse order of foreign keys to avoid issues
$tables = ['admin_sessions', 'feedbacks', 'orders', 'settings', 'staff', 'drivers', 'admins', 'users'];
foreach ($tables as $table) {
    $conn->query("DROP TABLE IF EXISTS `$table`");
}

echo "Creating tables...\n";

// Create all tables
$sql = file_get_contents('backend/config/database_setup.sql');
$queries = explode(';', $sql);

foreach ($queries as $query) {
    $query = trim($query);
    if (!empty($query)) {
        if (!$conn->query($query)) {
            echo "Error creating table: " . $conn->error . "\n";
        }
    }
}

echo "✓ Database schema created.\n";

// 1. Create admin user
$adminEmail = 'admin@drishtiaqua.local';
$adminPassword = 'Admin@1234';
$adminName = 'Admin User';
$hashedAdminPassword = password_hash($adminPassword, PASSWORD_BCRYPT);

$query = "INSERT INTO admins (name, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$role = 'admin';
$stmt->bind_param("ssss", $adminName, $adminEmail, $hashedAdminPassword, $role);
if ($stmt->execute()) {
    echo "✓ Admin user created!\n";
} else {
    echo "Error seeding admin: " . $conn->error . "\n";
}

// 2. Create test user
$userEmail = 'test@drishtiaqua.local';
$userPassword = 'Test@1234';
$userName = 'Test Customer';
$userPhone = '9876543210';
$hashedUserPassword = password_hash($userPassword, PASSWORD_BCRYPT);
$street = '123 Main St';
$area = 'Salt Lake';
$city = 'Kolkata';
$pincode = '700091';

$query = "INSERT INTO users (name, phone, email, password, street, area, city, pincode) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssssssss", $userName, $userPhone, $userEmail, $hashedUserPassword, $street, $area, $city, $pincode);
if ($stmt->execute()) {
    $userId = $conn->insert_id;
    echo "✓ Test user created!\n";
} else {
    echo "Error seeding user: " . $conn->error . "\n";
}

// 3. Create default settings
$settings = [
    'app_name' => 'Drishti Aqua',
    'app_email' => 'noreply@drishtiaqua.local',
    'support_email' => 'support@drishtiaqua.local',
    'phone' => '+91 98765 43210',
    'address' => '123 Water Street, Sector 5, Salt Lake, Kolkata, 700091',
    'delivery_fee' => '50.00',
    'min_order' => '120.00',
    'jar_price' => '60.00',
    'tanker_price' => '1.00'
];

$stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
foreach ($settings as $key => $value) {
    $stmt->bind_param("ss", $key, $value);
    $stmt->execute();
}
echo "✓ Default settings seeded.\n";

// 4. Seed dummy Drivers
$drivers = [
    ['name' => 'John Doe', 'phone' => '9988776655', 'email' => 'john@drishtiaqua.local', 'vehicle' => 'Gallon Truck A', 'is_online' => 1],
    ['name' => 'Robert Smith', 'phone' => '8877665544', 'email' => 'robert@drishtiaqua.local', 'vehicle' => 'Gallon Truck B', 'is_online' => 1],
    ['name' => 'David Lee', 'phone' => '7766554433', 'email' => 'david@drishtiaqua.local', 'vehicle' => 'Mini Tanker A', 'is_online' => 0],
    ['name' => 'James Wilson', 'phone' => '6655443322', 'email' => 'james@drishtiaqua.local', 'vehicle' => 'Gallon Van C', 'is_online' => 1],
    ['name' => 'Michael Brown', 'phone' => '5544332211', 'email' => 'michael@drishtiaqua.local', 'vehicle' => 'Mega Tanker A', 'is_online' => 0]
];

$driverIds = [];
$stmt = $conn->prepare("INSERT INTO drivers (name, phone, email, vehicle, is_online) VALUES (?, ?, ?, ?, ?)");
foreach ($drivers as $d) {
    $stmt->bind_param("ssssi", $d['name'], $d['phone'], $d['email'], $d['vehicle'], $d['is_online']);
    $stmt->execute();
    $driverIds[] = $conn->insert_id;
}
echo "✓ Sample drivers seeded.\n";

// 5. Seed dummy Staff / Delivery Partners
$staff = [
    ['name' => 'Emily Davis', 'email' => 'emily@drishtiaqua.local', 'role' => 'Delivery Partner', 'is_online' => 1],
    ['name' => 'Jessica Taylor', 'email' => 'jessica@drishtiaqua.local', 'role' => 'Customer Support', 'is_online' => 0],
    ['name' => 'Daniel Thomas', 'email' => 'daniel@drishtiaqua.local', 'role' => 'Delivery Partner', 'is_online' => 1],
    ['name' => 'Sarah White', 'email' => 'sarah@drishtiaqua.local', 'role' => 'Delivery Partner', 'is_online' => 0]
];

$stmt = $conn->prepare("INSERT INTO staff (name, email, role, is_online) VALUES (?, ?, ?, ?)");
foreach ($staff as $s) {
    $stmt->bind_param("sssi", $s['name'], $s['email'], $s['role'], $s['is_online']);
    $stmt->execute();
}
echo "✓ Sample staff seeded.\n";

// 6. Create sample orders for test user (assigning some to drivers)
$orders = [
    [
        'item_name' => '20L Premium Water Jar',
        'quantity' => 2,
        'returned_jars' => 2,
        'status' => 'Delivered',
        'delivery_date' => date('Y-m-d', strtotime('-3 days')),
        'total_price' => 120.00,
        'payment_mode' => 'Cash on Delivery',
        'driver_id' => $driverIds[0], // John Doe
        'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'item_name' => 'Water Tanker (2000L)',
        'quantity' => 1,
        'returned_jars' => 0,
        'status' => 'Delivered',
        'delivery_date' => date('Y-m-d', strtotime('-2 days')),
        'total_price' => 2000.00,
        'payment_mode' => 'Online Payment',
        'driver_id' => $driverIds[1], // Robert Smith
        'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'item_name' => '20L Premium Water Jar',
        'quantity' => 3,
        'returned_jars' => 0,
        'status' => 'Pending',
        'delivery_date' => date('Y-m-d', strtotime('+1 day')),
        'total_price' => 180.00,
        'payment_mode' => 'Cash on Delivery',
        'driver_id' => $driverIds[3], // James Wilson
        'created_at' => date('Y-m-d H:i:s')
    ]
];

$stmt = $conn->prepare("INSERT INTO orders (user_id, driver_id, item_name, quantity, returned_jars, status, delivery_date, total_price, payment_mode, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$orderIds = [];
foreach ($orders as $o) {
    $stmt->bind_param(
        "iisiissdss",
        $userId,
        $o['driver_id'],
        $o['item_name'],
        $o['quantity'],
        $o['returned_jars'],
        $o['status'],
        $o['delivery_date'],
        $o['total_price'],
        $o['payment_mode'],
        $o['created_at']
    );
    if ($stmt->execute()) {
        $orderIds[] = $conn->insert_id;
    }
}
echo "✓ Sample orders seeded.\n";

// 7. Create sample feedbacks
// Feedbacks on landing page
$feedbacks = [
    [
        'name' => 'Sarah Johnson',
        'email' => 'sarah@example.com',
        'user_id' => null,
        'order_id' => null,
        'rating' => 5,
        'message' => 'The app makes booking so easy. The delivery guy was polite and helped set up the heavy bottles. Highly recommended!',
        'created_at' => date('Y-m-d H:i:s', strtotime('-10 days'))
    ],
    [
        'name' => 'Michael Chen',
        'email' => 'michael@example.com',
        'user_id' => null,
        'order_id' => null,
        'rating' => 5,
        'message' => 'We order a tanker for our apartment complex every week. Drishti Aqua has never missed a slot. Very reliable service.',
        'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
    ],
    [
        'name' => 'Priya Patel',
        'email' => 'priya@example.com',
        'user_id' => null,
        'order_id' => null,
        'rating' => 4,
        'message' => 'Water tastes great and the bottles are always clean. Best service in the city by far. The express delivery is a lifesaver.',
        'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    // Feedback from test user for their first order
    [
        'name' => 'Test Customer',
        'email' => 'test@drishtiaqua.local',
        'user_id' => $userId,
        'order_id' => $orderIds[0], // Linked to order 1
        'rating' => 5,
        'message' => 'Amazing fast service. Jars were brand new and sealed properly!',
        'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ]
];

$stmt = $conn->prepare("INSERT INTO feedbacks (name, email, user_id, order_id, rating, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
foreach ($feedbacks as $f) {
    $stmt->bind_param(
        "ssiiiss",
        $f['name'],
        $f['email'],
        $f['user_id'],
        $f['order_id'],
        $f['rating'],
        $f['message'],
        $f['created_at']
    );
    $stmt->execute();
}
echo "✓ Sample feedbacks seeded.\n";

$conn->close();
echo "🎉 DB Setup and Seeding Completed Successfully!\n";
?>
