<?php
// Admin Panel Test & Status Page
session_start();
require_once 'backend/config/database.php';

$status = [];
$errors = [];

// Check admin table
$checkAdmin = $conn->query("SELECT COUNT(*) as count FROM admins");
$adminRow = $checkAdmin->fetch_assoc();
$status['admins'] = $adminRow['count'] . " admin user(s)";

// Check users table
$checkUsers = $conn->query("SELECT COUNT(*) as count FROM users");
$usersRow = $checkUsers->fetch_assoc();
$status['users'] = $usersRow['count'] . " user(s)";

// Check orders table
$checkOrders = $conn->query("SELECT COUNT(*) as count FROM orders");
$ordersRow = $checkOrders->fetch_assoc();
$status['orders'] = $ordersRow['count'] . " order(s)";

// Check feedbacks table
$checkFeedbacks = $conn->query("SELECT COUNT(*) as count FROM feedbacks");
$feedbacksRow = $checkFeedbacks->fetch_assoc();
$status['feedbacks'] = $feedbacksRow['count'] . " feedback(s)";

// Check admin login
$testEmail = 'admin@drishtiaqua.local';
$checkTestAdmin = $conn->prepare("SELECT id, email FROM admins WHERE email = ?");
$checkTestAdmin->bind_param("s", $testEmail);
$checkTestAdmin->execute();
$result = $checkTestAdmin->get_result();
if ($result->num_rows > 0) {
    $status['test_admin'] = "✓ Test admin exists";
} else {
    $errors[] = "Test admin not found";
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Setup Status</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="max-w-2xl mx-auto py-12 px-4">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Drishti Aqua Admin Panel</h1>
            <p class="text-slate-600 mb-8">Setup Status & Quick Links</p>

            <!-- Status Grid -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <?php foreach ($status as $key => $value): ?>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-sm text-slate-600 capitalize"><?php echo str_replace('_', ' ', $key); ?></p>
                        <p class="text-lg font-bold text-green-700"><?php echo $value; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Test Credentials -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                <h2 class="font-bold text-blue-900 mb-3">Test Admin Credentials</h2>
                <div class="space-y-2 font-mono text-sm">
                    <p><strong>Email:</strong> admin@drishtiaqua.local</p>
                    <p><strong>Password:</strong> Admin@1234</p>
                </div>
            </div>

            <!-- Admin Panel Links -->
            <div class="space-y-3">
                <h2 class="font-bold text-slate-800 mb-4">Admin Panel Pages</h2>
                
                <a href="admin/login.php" class="block w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-center transition">
                    🔐 Admin Login
                </a>
                <a href="admin/index.php" class="block w-full px-4 py-3 bg-slate-600 text-white rounded-lg hover:bg-slate-700 font-medium text-center transition">
                    📊 Admin Dashboard (requires login)
                </a>
                
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <a href="admin/users.php" class="px-3 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium text-center transition text-sm">
                        👥 Users
                    </a>
                    <a href="admin/orders.php" class="px-3 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium text-center transition text-sm">
                        📦 Orders
                    </a>
                    <a href="admin/feedbacks.php" class="px-3 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium text-center transition text-sm">
                        ⭐ Feedbacks
                    </a>
                    <a href="admin/settings.php" class="px-3 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-medium text-center transition text-sm">
                        ⚙️ Settings
                    </a>
                </div>
            </div>

            <!-- Errors -->
            <?php if (!empty($errors)): ?>
                <div class="mt-8 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="font-bold text-red-900 mb-2">Issues Found:</h3>
                    <?php foreach ($errors as $error): ?>
                        <p class="text-red-700">❌ <?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- User Frontend Link -->
            <div class="mt-8 pt-8 border-t">
                <p class="text-slate-600 mb-3">Need to access the user frontend?</p>
                <a href="frontend/index.php" class="inline-block px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition">
                    🌊 User Frontend
                </a>
            </div>
        </div>
    </div>
</body>
</html>
