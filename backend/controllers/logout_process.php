<?php
// backend/controllers/logout_process.php
session_start();
session_unset();
session_destroy();
// Logout ke baad frontend ke index page (Home) par bhej do
header("Location: ../../frontend/index.php"); 
exit();
?>