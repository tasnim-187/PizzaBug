<?php
// start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// clear admin session
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);

// destroy session
session_destroy();

// redirect to login
header("Location: login.php");
exit;
?>
