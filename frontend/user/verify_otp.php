<?php
// frontend/user/verify_otp.php
session_start();

if (!isset($_SESSION['otp'])) {
    header("Location: login.php");
    exit();
}

$action = $_GET['action'] ?? 'register';
$email = $_SESSION['otp_email'] ?? '';

$error = '';
if (isset($_SESSION['otp_error'])) {
    $error = $_SESSION['otp_error'];
    unset($_SESSION['otp_error']);
}

// Resend success message handle karne ke liye
$success = '';
if (isset($_SESSION['resend_success'])) {
    $success = $_SESSION['resend_success'];
    unset($_SESSION['resend_success']);
}

$path = "../";
include '../includes/header.php';
?>

<div class="bg-slate-50 min-h-[80vh] flex items-center justify-center p-4 py-12 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-500/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-sm w-full bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden relative z-10">
        <div class="h-2 w-full bg-gradient-to-r from-blue-600 to-cyan-400"></div>
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-3xl mx-auto mb-6 shadow-inner ring-4 ring-blue-50/50">
                <i class="ph-fill ph-envelope-open"></i>
            </div>

            <h2 class="text-2xl font-bold text-slate-800 mb-2">Check your email</h2>
            <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                We've sent a 6-digit secure code to<br>
                <span class="font-bold text-slate-800"><?php echo htmlspecialchars($email); ?></span>
            </p>

            <?php if($success): ?>
                <div class="bg-green-50 text-green-600 p-2 rounded-lg text-sm font-bold mb-6 border border-green-100">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-2 rounded-lg text-sm font-bold mb-6 animate-bounce">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

          <form method="POST" action="../../backend/controllers/verify_otp_process.php?action=<?php echo htmlspecialchars($action); ?>">
                <input type="text" name="otp" maxlength="6" required autocomplete="off"
                    class="w-full text-center text-3xl tracking-[0.5em] font-black py-4 bg-slate-50 border-2 border-slate-200 rounded-xl outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all text-slate-800 mb-6 placeholder:text-slate-300"
                    placeholder="------" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                <button type="submit" class="w-full bg-slate-900 hover:bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                    <span>Verify & Proceed</span> <i class="ph-bold ph-check-circle"></i>
                </button>
            </form>

            <div class="mt-6 text-sm text-slate-500">
                Didn't receive the email? 
                <a href="../../backend/controllers/resend_otp_process.php?action=<?php echo $action; ?>" class="text-blue-600 font-bold hover:underline">Resend OTP</a>
                <span class="mx-1">or</span>
                <a href="login.php" class="text-slate-400 hover:underline">Cancel</a>
            </div>
        </div>
    </div>
</div>

<?php 
include '../includes/footer.php'; 
?>