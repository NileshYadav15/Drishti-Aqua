<?php
// backend/controllers/resend_otp_process.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check karein ki kya user ka data session mein hai
if (!isset($_SESSION['temp_user']) && !isset($_SESSION['otp_email'])) {
    header("Location: ../../frontend/user/register.php");
    exit();
}

$email = $_SESSION['otp_email'];
$name = $_SESSION['temp_user']['name'] ?? 'User';
$action = $_GET['action'] ?? 'register';

// Naya OTP generate karein
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    $mail->SMTPAuth   = defined('SMTP_AUTH') ? SMTP_AUTH : true;
    $mail->Username   = defined('SMTP_USERNAME') ? SMTP_USERNAME : ''; 
    $mail->Password   = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : ''; // App Password
    $mail->SMTPSecure = defined('SMTP_SECURE') && SMTP_SECURE === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 587;

    $mail->setFrom(defined('MAIL_FROM_ADDRESS') ? MAIL_FROM_ADDRESS : 'noreply@drishtiaqua.local', defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Drishti Aqua Security');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'New OTP: Verify your Drishti Aqua Account';
    $mail->Body    = "
        <div style='font-family: Arial, sans-serif; max-width: 500px; margin: auto; padding: 20px; border: 1px solid #e5e7eb; border-radius: 12px; text-align: center;'>
            <h2 style='color: #2563eb;'>Drishti Aqua</h2>
            <p style='color: #4b5563;'>Apka naya OTP code yeh hai:</p>
            <div style='margin: 20px 0;'>
                <span style='font-size: 28px; font-weight: bold; background: #f3f4f6; padding: 12px 24px; letter-spacing: 6px; border-radius: 8px; color: #1e3a8a;'>{$otp}</span>
            </div>
            <p style='color: #9ca3af; font-size: 12px;'>Purana OTP ab kaam nahi karega.</p>
        </div>
    ";
    
    $mail->send();
    $_SESSION['resend_success'] = "Naya OTP aapke email par bhej diya gaya hai!";
    header("Location: ../../frontend/user/verify_otp.php?action=" . $action);
    exit();

} catch (Exception $e) {
    $_SESSION['resend_success'] = "Dev Mode OTP Bypass: " . $otp;
    header("Location: ../../frontend/user/verify_otp.php?action=" . $action);
    exit();
}