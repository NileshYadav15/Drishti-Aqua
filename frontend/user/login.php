<?php
// frontend/user/login.php
session_start();

// Error display
$error = '';
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

// 🔴 Header Include
$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-[80vh] flex items-center justify-center p-4 py-12">
    <div class="max-w-md w-full bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="ph-fill ph-drop"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Welcome Back</h2>
                <p class="text-sm text-slate-500 mt-1">Login to book your water</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-bold text-center mb-6 border border-red-100">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="../../backend/controllers/login_process.php" class="space-y-4">
                <div><input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all"></div>
                <div><input type="password" name="password" required placeholder="Password" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-blue-500 focus:bg-white transition-all tracking-widest"></div>
                
                <div class="text-right">
                    <a href="forgot_password.php" class="text-sm font-bold text-blue-600 hover:underline">Forgot Password?</a>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 mt-2">
                    <span>Secure Login</span> <i class="ph-bold ph-sign-in"></i>
                </button>
            </form>
            <div class="mt-6 text-center text-sm font-medium text-slate-500">
                Don't have an account? <a href="register.php" class="text-blue-600 hover:underline">Create one</a>
            </div>
        </div>
    </div>
</div>

<?php 
// 🔴 Footer Include
include '../includes/footer.php'; 
?>