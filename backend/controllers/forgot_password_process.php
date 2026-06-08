<?php
// backend/controllers/forgot_password_process.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // 1. Verify user exists in database
    $stmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $name = $user['name'];

        // 2. Generate OTP & Save to Session
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email; // Ise hum password reset karte waqt use karenge

        // 3. Send Email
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
            $mail->Subject = 'Password Reset OTP - Drishti Aqua';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 500px; margin: auto; padding: 20px; border: 1px solid #e5e7eb; border-radius: 12px; text-align: center;'>
                    <h2 style='color: #2563eb;'>Drishti Aqua</h2>
                    <p style='color: #4b5563;'>Hello <b>{$name}</b>,</p>
                    <p style='color: #4b5563;'>Aapke password reset request ke liye OTP niche diya gaya hai:</p>
                    <div style='margin: 20px 0;'>
                        <span style='font-size: 28px; font-weight: bold; background: #f3f4f6; padding: 12px 24px; letter-spacing: 6px; border-radius: 8px; color: #1e3a8a;'>{$otp}</span>
                    </div>
                    <p style='color: #9ca3af; font-size: 12px;'>Agar aapne ye request nahi ki thi, toh is email ko ignore karein.</p>
                </div>
            ";
            
            $mail->send();
            
            // Verify OTP page par bhejein (action=forgot)
            header("Location: ../../frontend/user/verify_otp.php?action=forgot");
            exit();

        } catch (Exception $e) {
            $_SESSION['resend_success'] = "Dev Mode OTP Bypass: " . $otp;
            header("Location: ../../frontend/user/verify_otp.php?action=forgot");
            exit();
        }
    } else {
        // User nahi mila
        $_SESSION['forgot_error'] = "Ye email registered nahi hai!";
        header("Location: ../../frontend/user/forgot_password.php");
        exit();
    }
} else {
    header("Location: ../../frontend/user/forgot_password.php");
    exit();
}
?>