<?php
// backend/controllers/admin_settings_process.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/admin_auth.php';
require_once __DIR__ . '/../libs/helpers.php';

if (!is_admin_logged_in()) {
    header("Location: ../../admin/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $formType = $_POST['form_type'] ?? '';
    
    $settingsToUpdate = [];

    if ($formType === 'app') {
        $settingsToUpdate['app_name'] = sanitize_input($_POST['app_name'] ?? '');
        $settingsToUpdate['app_email'] = sanitize_input($_POST['app_email'] ?? '');
        $settingsToUpdate['support_email'] = sanitize_input($_POST['support_email'] ?? '');
    } elseif ($formType === 'contact') {
        $settingsToUpdate['phone'] = sanitize_input($_POST['phone'] ?? '');
        $settingsToUpdate['address'] = sanitize_input($_POST['address'] ?? '');
    } elseif ($formType === 'delivery') {
        $settingsToUpdate['delivery_fee'] = number_format((float)($_POST['delivery_fee'] ?? 0.00), 2, '.', '');
        $settingsToUpdate['min_order'] = number_format((float)($_POST['min_order'] ?? 0.00), 2, '.', '');
        $settingsToUpdate['jar_price'] = number_format((float)($_POST['jar_price'] ?? 0.00), 2, '.', '');
        $settingsToUpdate['tanker_price'] = number_format((float)($_POST['tanker_price'] ?? 0.00), 2, '.', '');
    }

    if (!empty($settingsToUpdate)) {
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        
        $success = true;
        foreach ($settingsToUpdate as $key => $val) {
            $stmt->bind_param("sss", $key, $val, $val);
            if (!$stmt->execute()) {
                $success = false;
            }
        }

        if ($success) {
            $_SESSION['admin_success'] = "Settings updated successfully.";
        } else {
            $_SESSION['admin_error'] = "Some settings failed to update.";
        }
    } else {
        $_SESSION['admin_error'] = "Invalid form submission.";
    }

    header("Location: ../../admin/settings.php");
    exit();
} else {
    header("Location: ../../admin/settings.php");
    exit();
}
?>
