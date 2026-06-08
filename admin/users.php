<?php
// Admin Users Management
session_start();
require_once '../backend/controllers/admin_auth.php';
require_once '../backend/controllers/admin_users_controller.php';

require_admin_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - Drishti Aqua Admin</title>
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
                <a href="users.php" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg font-medium">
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
                <h2 class="text-2xl font-bold text-slate-800">Users Management</h2>
                <button onclick="alert('Add user feature coming soon!')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2">
                    <i class="ph-bold ph-plus"></i> Add User
                </button>
            </div>
        </div>

        <!-- Content -->
        <div class="p-8 flex-1">
            <!-- Users Table -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-6">All Users</h3>
                
                <!-- Search Bar -->
                <div class="mb-6">
                    <input type="text" id="searchInput" placeholder="Search users by name or email..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 focus:bg-white transition">
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b">
                            <tr class="text-slate-600">
                                <th class="text-left py-4 px-4 font-semibold">Name</th>
                                <th class="text-left py-4 px-4 font-semibold">Email</th>
                                <th class="text-left py-4 px-4 font-semibold">Phone</th>
                                <th class="text-left py-4 px-4 font-semibold">Joined</th>
                                <th class="text-left py-4 px-4 font-semibold">Orders</th>
                                <th class="text-left py-4 px-4 font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <tr class="border-b hover:bg-slate-50 transition">
                                        <td class="py-4 px-4 font-medium text-slate-800"><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                        <td class="py-4 px-4 text-slate-600"><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                        <td class="py-4 px-4">
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold"><?php echo $user['order_count'] ?? 0; ?></span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <button onclick="alert('View/Edit feature coming soon!')" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">View</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-500">No users found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>

</body>
</html>
