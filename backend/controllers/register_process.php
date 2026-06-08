<?php
// backend/controllers/register_process.php
session_start();

// Database connection
require_once __DIR__ . '/../config/database.php';

// Naye 'libs' folder ke hisaab se PHPMailer ke paths
require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Secure database query
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check = $stmt->get_result();

    if ($check->num_rows > 0) {
        $_SESSION['register_error'] = "Email already registered! Please login.";
        header("Location: ../../frontend/user/register.php");
        exit();
    } else {
        $otp = rand(100000, 999999);
        
        $_SESSION['temp_user'] = [
            'name' => $name, 
            'phone' => $phone, 
            'email' => $email, 
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;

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
            $mail->Subject = 'Verify your Drishti Aqua Account';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 500px; margin: auto; padding: 20px; border: 1px solid #e5e7eb; border-radius: 12px; text-align: center;'>
                    <h2 style='color: #2563eb;'>Drishti Aqua</h2>
                    <p style='color: #4b5563;'>Hello <b>{$name}</b>,</p>
                    <p style='color: #4b5563;'>Your One Time Password (OTP) for registration is:</p>
                    <div style='margin: 20px 0;'>
                        <span style='font-size: 28px; font-weight: bold; background: #f3f4f6; padding: 12px 24px; letter-spacing: 6px; border-radius: 8px; color: #1e3a8a;'>{$otp}</span>
                    </div>
                    <p style='color: #9ca3af; font-size: 12px;'>Please do not share this OTP. Valid for 10 minutes.</p>
                </div>
            ";
            
            $mail->send();
            
            header("Location: ../../frontend/user/verify_otp.php?action=register");
            exit();

        } catch (Exception $e) {
            $_SESSION['resend_success'] = "Dev Mode OTP Bypass: " . $otp;
            header("Location: ../../frontend/user/verify_otp.php?action=register");
            exit();
        }
    }
} else {
    header("Location: ../../frontend/user/register.php");
    exit();
}
?>