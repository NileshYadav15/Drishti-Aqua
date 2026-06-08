<?php
// frontend/user/reset_password.php
session_start();

// Security check: Agar sidhe URL access kar raha hai bina OTP verify kiye
if (!isset($_SESSION['otp_email'])) {
    header("Location: login.php");
    exit();
}

$error = '';
if (isset($_SESSION['reset_error'])) {
    $error = $_SESSION['reset_error'];
    unset($_SESSION['reset_error']);
}

$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-[80vh] flex items-center justify-center p-4 py-12">
    <div class="max-w-md w-full bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="ph-fill ph-shield-check"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Set New Password</h2>
                <p class="text-sm text-slate-500 mt-1">Create a strong password</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-bold text-center mb-6 border border-red-100">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="../../backend/controllers/reset_password_process.php" class="space-y-4">
                <div><input type="password" name="new_password" required placeholder="New Password" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-green-500 focus:bg-white transition-all tracking-widest"></div>
                <div><input type="password" name="confirm_password" required placeholder="Confirm New Password" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl font-medium outline-none focus:border-green-500 focus:bg-white transition-all tracking-widest"></div>
                
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 mt-4">
                    <span>Update Password</span> <i class="ph-bold ph-check-circle"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>