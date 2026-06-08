<?php
// Admin Dashboard
session_start();
require_once '../backend/controllers/admin_auth.php';
require_once '../backend/controllers/admin_dashboard_controller.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Drishti Aqua</title>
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
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg font-medium">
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
                <a href="settings.php" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-800 rounded-lg transition">
                    <i class="ph-bold ph-gear"></i> Settings
                </a>
            </nav>
        </div>

        <div class="mt-auto p-6 border-t border-blue-800">
            <div class="bg-blue-800 rounded-lg p-4 mb-4">
                <p class="text-sm text-blue-200 mb-2">Admin:</p>
                <p class="font-bold text-white"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></p>
            </div>
            <a href="logout.php" class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg font-medium transition">
                <i class="ph-bold ph-sign-out"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-auto flex flex-col">
        <!-- Top Bar -->
        <div class="bg-white shadow">
            <div class="px-8 py-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-slate-800">Dashboard</h2>
                <div class="flex items-center gap-4">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                        <i class="ph-bold ph-bell"></i> Notifications
                    </button>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="p-8 flex-1">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Users -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-slate-600 text-sm font-medium">Total Users</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2"><?php echo $total_users ?? 0; ?></h3>
                            <p class="text-xs text-green-600 mt-2">+12% from last month</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="ph-fill ph-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-slate-600 text-sm font-medium">Total Orders</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2"><?php echo $total_orders ?? 0; ?></h3>
                            <p class="text-xs text-green-600 mt-2">+8% from last month</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="ph-fill ph-package text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Pending Orders -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-slate-600 text-sm font-medium">Pending Orders</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2"><?php echo $pending_orders ?? 0; ?></h3>
                            <p class="text-xs text-orange-600 mt-2">Needs attention</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="ph-fill ph-clock text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Avg Rating -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-slate-600 text-sm font-medium">Avg Rating</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2"><?php echo number_format($avg_rating ?? 0, 1); ?>/5</h3>
                            <div class="flex gap-1 mt-2">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <i class="ph-fill ph-star text-yellow-400 text-xs"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="ph-fill ph-star text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Orders -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Recent Orders</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b">
                                <tr class="text-slate-600">
                                    <th class="text-left py-3 font-semibold">Order ID</th>
                                    <th class="text-left py-3 font-semibold">Customer</th>
                                    <th class="text-left py-3 font-semibold">Status</th>
                                    <th class="text-left py-3 font-semibold">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_orders)): ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr class="border-b hover:bg-slate-50">
                                            <td class="py-3">#<?php echo $order['id']; ?></td>
                                            <td class="py-3"><?php echo htmlspecialchars($order['name'] ?? 'N/A'); ?></td>
                                            <td class="py-3">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                                    <?php
                                                    switch(strtolower($order['status'] ?? '')) {
                                                        case 'delivered': echo 'bg-green-100 text-green-700'; break;
                                                        case 'pending': echo 'bg-orange-100 text-orange-700'; break;
                                                        case 'cancelled': echo 'bg-red-100 text-red-700'; break;
                                                        default: echo 'bg-slate-100 text-slate-700';
                                                    }
                                                    ?>
                                                ">
                                                    <?php echo ucfirst($order['status'] ?? 'N/A'); ?>
                                                </span>
                                            </td>
                                            <td class="py-3 text-slate-600"><?php echo date('d M Y', strtotime($order['created_at'] ?? date('Y-m-d'))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-3 text-center text-slate-500">No recent orders</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="orders.php" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">View All Orders →</a>
                    </div>
                </div>

                <!-- Sidebar Widgets -->
                <div class="space-y-6">
                    <!-- Quick Stats -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Quick Stats</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                                <span class="text-slate-700 font-medium">New Users Today</span>
                                <span class="text-blue-600 font-bold"><?php echo $new_users_today ?? 0; ?></span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                                <span class="text-slate-700 font-medium">Orders Today</span>
                                <span class="text-green-600 font-bold"><?php echo $orders_today ?? 0; ?></span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                                <span class="text-slate-700 font-medium">In Progress</span>
                                <span class="text-orange-600 font-bold"><?php echo $in_progress ?? 0; ?></span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                                <span class="text-slate-700 font-medium">Reviews This Month</span>
                                <span class="text-purple-600 font-bold"><?php echo $reviews_this_month ?? 0; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Live Fleet & Support Status -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="text-lg font-bold text-slate-800">Live Operations</h3>
                            <span class="flex h-3.5 w-3.5 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mb-6 font-medium">Active fleet & support partners online.</p>
                        
                        <div class="space-y-5">
                            <!-- Online Drivers -->
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-sm font-semibold">
                                    <span class="text-slate-700 flex items-center gap-2">
                                        <i class="ph-bold ph-truck text-emerald-600 bg-emerald-50 p-1.5 rounded-lg text-base"></i>
                                        Online Drivers
                                    </span>
                                    <span class="text-slate-800 font-bold"><?php echo $online_drivers; ?> <span class="text-slate-400">/ <?php echo $total_drivers; ?></span></span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: <?php echo $total_drivers > 0 ? ($online_drivers / $total_drivers * 100) : 0; ?>%"></div>
                                </div>
                            </div>

                            <!-- Online Staff / Partners -->
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-sm font-semibold">
                                    <span class="text-slate-700 flex items-center gap-2">
                                        <i class="ph-bold ph-users text-cyan-600 bg-cyan-50 p-1.5 rounded-lg text-base"></i>
                                        Delivery Partners
                                    </span>
                                    <span class="text-slate-800 font-bold"><?php echo $online_staff; ?> <span class="text-slate-400">/ <?php echo $total_staff; ?></span></span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-cyan-500 h-full rounded-full transition-all duration-500" style="width: <?php echo $total_staff > 0 ? ($online_staff / $total_staff * 100) : 0; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
