<?php
// Admin Login Page
session_start();

$error = '';
if (isset($_SESSION['admin_error'])) {
    $error = $_SESSION['admin_error'];
    unset($_SESSION['admin_error']);
}

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Drishti Aqua</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

<div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-600/10 to-blue-900/10 pointer-events-none"></div>

<div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden relative z-10">
    <!-- Top bar accent -->
    <div class="h-2 w-full bg-gradient-to-r from-blue-600 to-blue-900"></div>
    
    <div class="p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg">
                <i class="ph-fill ph-shield-admin"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">Admin Portal</h2>
            <p class="text-sm text-slate-500 mt-1">Drishti Aqua Management System</p>
        </div>

        <!-- Error Display -->
        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm font-bold text-center mb-6 border border-red-100 flex items-center gap-2">
                <i class="ph-bold ph-warning"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="../backend/controllers/admin_login_process.php" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Admin Email</label>
                <input type="email" name="email" required placeholder="admin@drishtiaqua.com" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all" autofocus>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all tracking-widest">
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-slate-300 cursor-pointer">
                <label for="remember" class="ml-2 text-sm font-medium text-slate-600 cursor-pointer">Remember me</label>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 mt-6">
                <span>Secure Login</span>
                <i class="ph-bold ph-sign-in"></i>
            </button>
        </form>
    </div>
</div>

</body>
</html>
