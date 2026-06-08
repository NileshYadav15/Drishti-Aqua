<?php
// Admin Settings Page
session_start();
require_once '../backend/controllers/admin_auth.php';
require_once '../backend/config/database.php';

require_admin_login();

// Default settings fallback
$settings = [
    'app_name' => 'Drishti Aqua',
    'app_email' => 'noreply@drishtiaqua.local',
    'support_email' => 'support@drishtiaqua.local',
    'phone' => '+91 98765 43210',
    'address' => '123 Water Street, Sector 5, Salt Lake, Kolkata, 700091',
    'delivery_fee' => 50.00,
    'min_order' => 120.00,
    'jar_price' => 60.00,
    'tanker_price' => 1.00
];

// Load from database
$res = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Drishti Aqua Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-slate-100">

<div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white shadow-lg flex flex-col">
        <div class="p-6">
            <div class="flex items-center gap-2 mb-8">
                <i class="ph-fill ph-drop text-3xl text-blue-300"></i>
                <div>
                    <h1 class="text-lg font-bold">Drishti Aqua</h1>
                    <p class="text-xs text-blue-200">Admin</p>
                </div>
            </div>

            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-800 rounded-lg transition">
                    <i class="ph-bold ph-house"></i> Dashboard
                </a>
                <a href="users.php" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-800 rounded-lg transition">
                    <i class="ph-bold ph-users"></i> Users
                </a>
                <a href="orders.php" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-800 rounded-lg transition">
                    <i class="ph-bold ph-package"></i> Orders
                </a>
                <a href="drivers.php" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-800 rounded-lg transition">
                    <i class="ph-bold ph-steering-wheel"></i> Delivery Partners
                </a>
                <a href="feedbacks.php" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-800 rounded-lg transition">
                    <i class="ph-bold ph-star"></i> Feedbacks
                </a>
                <a href="settings.php" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg font-medium">
                    <i class="ph-bold ph-gear"></i> Settings
                </a>
            </nav>
        </div>

        <div class="mt-auto p-6 border-t border-blue-800">
            <a href="logout.php" class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg font-medium transition">
                <i class="ph-bold ph-sign-out"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-auto flex flex-col">
        <!-- Top Bar -->
        <div class="bg-white shadow">
            <div class="px-8 py-4">
                <h2 class="text-2xl font-bold text-slate-800">Settings</h2>
            </div>
        </div>

        <!-- Content -->
        <div class="p-8 flex-1">
            <?php if (isset($_SESSION['admin_success'])): ?>
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-6 flex items-center gap-2 shadow-sm font-semibold max-w-4xl">
                    <i class="ph-bold ph-check-circle"></i>
                    <?php echo $_SESSION['admin_success']; unset($_SESSION['admin_success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['admin_error'])): ?>
                <div class="bg-red-100 border border-red-200 text-red-800 p-4 rounded-xl mb-6 flex items-center gap-2 shadow-sm font-semibold max-w-4xl">
                    <i class="ph-bold ph-warning"></i>
                    <?php echo $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl">
                
                <!-- Application Settings -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="ph-bold ph-app-window text-blue-600"></i>
                        Application
                    </h3>

                    <form action="../backend/controllers/admin_settings_process.php" method="POST" class="space-y-4">
                        <input type="hidden" name="form_type" value="app">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">App Name</label>
                            <input type="text" name="app_name" value="<?php echo htmlspecialchars($settings['app_name']); ?>" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">App Email</label>
                            <input type="email" name="app_email" value="<?php echo htmlspecialchars($settings['app_email']); ?>" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Support Email</label>
                            <input type="email" name="support_email" value="<?php echo htmlspecialchars($settings['support_email']); ?>" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                        </div>

                        <button type="submit" class="w-full mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Contact Settings -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="ph-bold ph-phone text-blue-600"></i>
                        Contact Information
                    </h3>

                    <form action="../backend/controllers/admin_settings_process.php" method="POST" class="space-y-4">
                        <input type="hidden" name="form_type" value="contact">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Phone</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($settings['phone']); ?>" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Address</label>
                            <textarea name="address" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500 h-20"><?php echo htmlspecialchars($settings['address']); ?></textarea>
                        </div>

                        <button type="submit" class="w-full mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Delivery & Pricing Settings -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="ph-bold ph-truck text-blue-600"></i>
                        Delivery & Pricing Settings
                    </h3>

                    <form action="../backend/controllers/admin_settings_process.php" method="POST" class="space-y-4">
                        <input type="hidden" name="form_type" value="delivery">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Delivery Fee (₹)</label>
                                <input type="number" name="delivery_fee" value="<?php echo $settings['delivery_fee']; ?>" step="0.01" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Minimum Order (₹)</label>
                                <input type="number" name="min_order" value="<?php echo $settings['min_order']; ?>" step="0.01" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">20L Jar Price (₹)</label>
                                <input type="number" name="jar_price" value="<?php echo $settings['jar_price']; ?>" step="0.01" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tanker Price (₹/L)</label>
                                <input type="number" name="tanker_price" value="<?php echo $settings['tanker_price']; ?>" step="0.01" required class="w-full px-4 py-2 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Security Settings -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <i class="ph-bold ph-lock text-blue-600"></i>
                        Security
                    </h3>

                    <div class="space-y-4">
                        <p class="text-sm text-slate-600 mb-4">Manage your admin account security</p>

                        <button onclick="alert('Change password feature coming soon!')" class="w-full px-4 py-2 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg font-medium transition">
                            Change Password
                        </button>

                        <button onclick="alert('Two-factor authentication coming soon!')" class="w-full px-4 py-2 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg font-medium transition">
                            Two-Factor Authentication
                        </button>

                        <button onclick="alert('Session logs feature coming soon!')" class="w-full px-4 py-2 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg font-medium transition">
                            View Session Logs
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
