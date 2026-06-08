<?php
session_start();

// Error display karne ka logic (jo backend se aayega)
$error = '';
if (isset($_SESSION['register_error'])) {
    $error = $_SESSION['register_error'];
    unset($_SESSION['register_error']); // Ek baar dikhane ke baad hata do
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Drishti Aqua</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">

<?php 
// Includes folder 'user' ke bahar hai, isliye '../includes/' use hoga
$path = "../"; 
include '../includes/header.php'; 
?>

<div class="flex-grow flex items-center justify-center p-4 py-24">
    <div class="max-w-md w-full bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="ph-fill ph-drop"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Create Account</h2>
                <p class="text-sm text-slate-500 mt-1">Join Drishti Aqua today</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-bold text-center mb-6 border border-red-100">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="../../backend/controllers/register_process.php" class="space-y-4">
                <div>
                    <input type="text" name="name" required placeholder="Full Name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
                <div>
                    <input type="tel" name="phone" required placeholder="Mobile Number" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
                <div>
                    <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
                <div>
                    <input type="password" name="password" required placeholder="Password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 mt-2">
                    <span>Send OTP & Register</span> <i class="ph-bold ph-arrow-right"></i>
                </button>
            </form>

            <div class="mt-6 text-center text-sm font-medium text-slate-500">
                Already have an account? <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
            </div>
        </div>
    </div>
</div>

<?php 
// Includes folder 'user' ke bahar hai
include '../includes/footer.php'; 
?>

</body>
</html>