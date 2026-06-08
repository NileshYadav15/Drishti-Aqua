<?php
// frontend/user/forgot_password.php
session_start();

$error = '';
if (isset($_SESSION['forgot_error'])) {
    $error = $_SESSION['forgot_error'];
    unset($_SESSION['forgot_error']);
}

$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-[80vh] flex items-center justify-center p-4 py-12">
    <div class="max-w-md w-full bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="ph-fill ph-lock-key"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Forgot Password</h2>
                <p class="text-sm text-slate-500 mt-1">Enter email to receive reset OTP</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-bold text-center mb-6 border border-red-100">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="../../backend/controllers/forgot_password_process.php" class="space-y-4">
                <div><input type="email" name="email" required placeholder="Registered Email Address" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-amber-500 focus:bg-white transition-all"></div>
                
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 mt-4">
                    <span>Send OTP</span> <i class="ph-bold ph-paper-plane-right"></i>
                </button>
            </form>
            <div class="mt-6 text-center text-sm font-medium text-slate-500">
                Remember your password? <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>