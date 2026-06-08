<?php
// Admin Orders Management
session_start();
require_once '../backend/controllers/admin_auth.php';
require_once '../backend/controllers/admin_orders_controller.php';

require_admin_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management - Drishti Aqua Admin</title>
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
                <a href="orders.php" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg font-medium">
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
                <h2 class="text-2xl font-bold text-slate-800">Orders Management</h2>
            </div>
        </div>

        <!-- Content -->
        <div class="p-8 flex-1">
            <?php if (isset($_SESSION['admin_success'])): ?>
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-6 flex items-center gap-2 shadow-sm font-semibold">
                    <i class="ph-bold ph-check-circle"></i>
                    <?php echo $_SESSION['admin_success']; unset($_SESSION['admin_success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['admin_error'])): ?>
                <div class="bg-red-100 border border-red-200 text-red-800 p-4 rounded-xl mb-6 flex items-center gap-2 shadow-sm font-semibold">
                    <i class="ph-bold ph-warning"></i>
                    <?php echo $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?>
                </div>
            <?php endif; ?>

            <!-- Orders Table -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-6">All Orders</h3>
                
                <!-- Filter -->
                <div class="mb-6 flex gap-4">
                    <select id="filterStatus" class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Scheduled">Scheduled</option>
                        <option value="Processing">Processing</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b">
                            <tr class="text-slate-600">
                                <th class="text-left py-4 px-4 font-semibold">Order ID</th>
                                <th class="text-left py-4 px-4 font-semibold">Customer</th>
                                <th class="text-left py-4 px-4 font-semibold">Item</th>
                                <th class="text-left py-4 px-4 font-semibold">Quantity</th>
                                <th class="text-left py-4 px-4 font-semibold">Status</th>
                                <th class="text-left py-4 px-4 font-semibold">Date</th>
                                <th class="text-left py-4 px-4 font-semibold">Delivery Partner</th>
                                <th class="text-left py-4 px-4 font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr class="border-b hover:bg-slate-50 transition">
                                        <td class="py-4 px-4 font-medium text-slate-800">#<?php echo $order['id']; ?></td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo htmlspecialchars($order['name'] ?? 'N/A'); ?></td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo htmlspecialchars($order['item_name'] ?? 'N/A'); ?></td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo $order['quantity']; ?></td>
                                        <td class="py-4 px-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                                <?php
                                                switch(strtolower($order['status'])) {
                                                    case 'delivered': echo 'bg-green-100 text-green-700'; break;
                                                    case 'pending': echo 'bg-orange-100 text-orange-700'; break;
                                                    case 'cancelled': echo 'bg-red-100 text-red-700'; break;
                                                    default: echo 'bg-blue-100 text-blue-700';
                                                }
                                                ?>
                                            ">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                        <td class="py-4 px-4">
                                            <form action="../backend/controllers/admin_assign_driver.php" method="POST" class="inline-block">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="driver_id" onchange="this.form.submit()" class="text-xs font-semibold bg-slate-50 border rounded-lg p-1.5 outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                                    <option value="">Unassigned</option>
                                                    <?php foreach ($all_drivers as $d): ?>
                                                        <option value="<?php echo $d['id']; ?>" <?php echo $order['driver_id'] == $d['id'] ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($d['name']); ?> (<?php echo $d['is_online'] ? 'Online' : 'Offline'; ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-4 px-4">
                                            <form action="../backend/controllers/admin_update_order_status.php" method="POST" class="inline-block">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="status" onchange="this.form.submit()" class="text-xs font-semibold bg-slate-50 border rounded-lg p-1.5 outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                                    <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Scheduled" <?php echo $order['status'] == 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                                    <option value="Processing" <?php echo $order['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                                    <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                    <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-500">No orders found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
