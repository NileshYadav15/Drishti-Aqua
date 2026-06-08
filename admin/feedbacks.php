<?php
// Admin Feedbacks Management
session_start();
require_once '../backend/controllers/admin_auth.php';
require_once '../backend/controllers/admin_feedbacks_controller.php';

require_admin_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedbacks - Drishti Aqua Admin</title>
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
                <a href="feedbacks.php" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg font-medium">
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
                <h2 class="text-2xl font-bold text-slate-800">Customer Feedbacks</h2>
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

            <!-- Feedbacks Grid -->
            <div class="space-y-4">
                <?php if (!empty($feedbacks)): ?>
                    <?php foreach ($feedbacks as $feedback): ?>
                        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($feedback['name'] ?? 'Anonymous'); ?></h3>
                                    <p class="text-sm text-slate-500"><?php echo htmlspecialchars($feedback['email'] ?? 'N/A'); ?></p>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center gap-1 justify-end mb-2">
                                        <?php for ($i = 0; $i < 5; $i++): ?>
                                            <i class="ph-fill ph-star <?php echo $i < $feedback['rating'] ? 'text-yellow-400' : 'text-slate-300'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="text-xs text-slate-500"><?php echo date('d M Y', strtotime($feedback['created_at'])); ?></span>
                                </div>
                            </div>

                            <p class="text-slate-600 mb-4"><?php echo htmlspecialchars($feedback['message']); ?></p>

                            <div class="flex gap-4 pt-4 border-t">
                                <button onclick="alert('Reply feature coming soon!')" class="px-4 py-2 bg-blue-100 text-blue-600 hover:bg-blue-200 rounded-lg font-medium text-sm transition">
                                    <i class="ph-bold ph-paper-plane-right"></i> Reply
                                </button>
                                <a href="../backend/controllers/admin_delete_feedback.php?id=<?php echo $feedback['id']; ?>" onclick="return confirm('Are you sure you want to delete this feedback?');" class="px-4 py-2 bg-red-100 text-red-600 hover:bg-red-200 rounded-lg font-medium text-sm transition flex items-center gap-1">
                                    <i class="ph-bold ph-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                        <i class="ph-bold ph-smiley text-6xl text-slate-300 mb-4"></i>
                        <p class="text-slate-500 text-lg">No feedbacks yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
