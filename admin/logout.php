<?php
// session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// clear admin session variables
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);

// redirect
header("Location: login.php");
exit;
?>
