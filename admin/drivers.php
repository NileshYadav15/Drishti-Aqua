<?php
// admin/drivers.php
session_start();
require_once '../backend/controllers/admin_auth.php';
require_once '../backend/config/database.php';

require_admin_login();

// Fetch all drivers and their tasks
$drivers = [];
$drivers_query = "SELECT * FROM drivers ORDER BY name ASC";
$drivers_res = $conn->query($drivers_query);
if ($drivers_res) {
    while ($driver = $drivers_res->fetch_assoc()) {
        $driver_id = (int)$driver['id'];

        // Fetch active tasks (Pending, Processing, Scheduled)
        $active_tasks = [];
        $active_stmt = $conn->prepare("
            SELECT o.id, o.item_name, o.quantity, o.status, o.delivery_date, u.name as customer_name
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.driver_id = ? AND o.status IN ('Pending', 'Processing', 'Scheduled')
            ORDER BY o.created_at DESC
        ");
        $active_stmt->bind_param("i", $driver_id);
        $active_stmt->execute();
        $active_res = $active_stmt->get_result();
        while ($row = $active_res->fetch_assoc()) {
            $active_tasks[] = $row;
        }

        // Fetch completed tasks (Delivered)
        $completed_tasks = [];
        $completed_stmt = $conn->prepare("
            SELECT o.id, o.item_name, o.quantity, o.status, o.delivery_date, u.name as customer_name
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.driver_id = ? AND o.status = 'Delivered'
            ORDER BY o.updated_at DESC
        ");
        $completed_stmt->bind_param("i", $driver_id);
        $completed_stmt->execute();
        $completed_res = $completed_stmt->get_result();
        while ($row = $completed_res->fetch_assoc()) {
            $completed_tasks[] = $row;
        }

        $driver['active_tasks'] = $active_tasks;
        $driver['completed_tasks'] = $completed_tasks;

        // Determine activity status
        if ($driver['is_online'] == 1) {
            $on_the_way = false;
            foreach ($active_tasks as $t) {
                if (in_array(strtolower($t['status']), ['processing', 'scheduled'])) {
                    $on_the_way = true;
                    break;
                }
            }
            $driver['activity'] = $on_the_way ? 'On the Way' : 'Idle';
        } else {
            $driver['activity'] = 'Offline';
        }

        $drivers[] = $driver;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Partners - Drishti Aqua Admin</title>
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
                <a href="drivers.php" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg font-medium">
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
                <h2 class="text-2xl font-bold text-slate-800">Delivery Partners Status</h2>
            </div>
        </div>

        <!-- Content -->
        <div class="p-8 flex-1">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($drivers as $d): ?>
                    <div class="bg-white rounded-3xl shadow-lg border border-slate-100 p-6 flex flex-col justify-between transition hover:shadow-xl relative overflow-hidden">
                        <!-- Top Accent line -->
                        <div class="absolute top-0 left-0 w-full h-1.5 <?php
                            if ($d['activity'] == 'On the Way') echo 'bg-blue-500';
                            elseif ($d['activity'] == 'Idle') echo 'bg-emerald-500';
                            else echo 'bg-slate-300';
                        ?>"></div>
                        
                        <div>
                            <!-- Header with badges -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl <?php
                                        if ($d['is_online']) echo 'bg-emerald-50 text-emerald-600';
                                        else echo 'bg-slate-50 text-slate-400';
                                    ?>">
                                        <i class="ph-fill ph-steering-wheel"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($d['name']); ?></h3>
                                        <p class="text-xs text-slate-400 font-semibold flex items-center gap-1">
                                            <i class="ph-fill ph-truck"></i> <?php echo htmlspecialchars($d['vehicle'] ?? 'No vehicle'); ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col items-end gap-1.5">
                                    <!-- Online Status Badge -->
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide <?php
                                        if ($d['is_online']) echo 'bg-emerald-100 text-emerald-700 border border-emerald-200';
                                        else echo 'bg-slate-100 text-slate-500 border border-slate-200';
                                    ?>">
                                        <?php echo $d['is_online'] ? 'Online' : 'Offline'; ?>
                                    </span>
                                    
                                    <!-- Live Activity Badge -->
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide flex items-center gap-1.5 <?php
                                        if ($d['activity'] == 'On the Way') echo 'bg-blue-100 text-blue-700 border border-blue-200';
                                        elseif ($d['activity'] == 'Idle') echo 'bg-emerald-100 text-emerald-700 border border-emerald-200';
                                        else echo 'bg-slate-100 text-slate-500 border border-slate-200';
                                    ?>">
                                        <?php if ($d['activity'] == 'On the Way'): ?>
                                            <span class="h-2 w-2 rounded-full bg-blue-500 animate-ping"></span>
                                        <?php endif; ?>
                                        <?php echo $d['activity']; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Contact Details -->
                            <div class="grid grid-cols-2 gap-4 text-xs bg-slate-50 p-3.5 rounded-2xl mb-6 border border-slate-100">
                                <div>
                                    <span class="text-slate-400 font-bold block uppercase tracking-wide mb-0.5">Phone</span>
                                    <span class="text-slate-700 font-semibold"><?php echo htmlspecialchars($d['phone'] ?? 'N/A'); ?></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-bold block uppercase tracking-wide mb-0.5">Email</span>
                                    <span class="text-slate-700 font-semibold break-words"><?php echo htmlspecialchars($d['email'] ?? 'N/A'); ?></span>
                                </div>
                            </div>

                            <!-- Tasks lists -->
                            <div class="space-y-4">
                                <!-- Active Tasks -->
                                <div>
                                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 flex items-center gap-1">
                                        <i class="ph-bold ph-clock-counter-clockwise"></i> Active Deliveries (<?php echo count($d['active_tasks']); ?>)
                                    </h4>
                                    <?php if (empty($d['active_tasks'])): ?>
                                        <p class="text-xs text-slate-400 italic bg-slate-50/50 p-2.5 rounded-xl border border-dashed text-center">No active tasks assigned.</p>
                                    <?php else: ?>
                                        <div class="space-y-2 max-h-40 overflow-y-auto pr-1">
                                            <?php foreach ($d['active_tasks'] as $t): ?>
                                                <div class="bg-blue-50/40 border border-blue-100/60 p-2.5 rounded-xl text-xs flex justify-between items-center hover:bg-blue-50 transition-colors">
                                                    <div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="font-bold text-slate-800">#<?php echo $t['id']; ?></span>
                                                            <span class="font-semibold text-slate-600"><?php echo htmlspecialchars($t['customer_name']); ?></span>
                                                        </div>
                                                        <span class="text-slate-500 block mt-0.5"><?php echo htmlspecialchars($t['item_name']); ?> (Qty: <?php echo $t['quantity']; ?>)</span>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-orange-100 text-orange-700">
                                                        <?php echo $t['status']; ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Completed Tasks -->
                                <div>
                                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 flex items-center gap-1">
                                        <i class="ph-bold ph-check-square"></i> Completed Deliveries (<?php echo count($d['completed_tasks']); ?>)
                                    </h4>
                                    <?php if (empty($d['completed_tasks'])): ?>
                                        <p class="text-xs text-slate-400 italic bg-slate-50/50 p-2.5 rounded-xl border border-dashed text-center">No completed tasks yet.</p>
                                    <?php else: ?>
                                        <div class="space-y-2 max-h-40 overflow-y-auto pr-1">
                                            <?php foreach ($d['completed_tasks'] as $t): ?>
                                                <div class="bg-slate-50 border border-slate-100 p-2.5 rounded-xl text-xs flex justify-between items-center hover:bg-slate-100/70 transition-colors">
                                                    <div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="font-bold text-slate-700">#<?php echo $t['id']; ?></span>
                                                            <span class="font-semibold text-slate-600"><?php echo htmlspecialchars($t['customer_name']); ?></span>
                                                        </div>
                                                        <span class="text-slate-400 block mt-0.5"><?php echo htmlspecialchars($t['item_name']); ?> (Qty: <?php echo $t['quantity']; ?>)</span>
                                                    </div>
                                                    <span class="text-[10px] text-slate-400 font-semibold">
                                                        <?php echo date('d M Y', strtotime($t['delivery_date'])); ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
