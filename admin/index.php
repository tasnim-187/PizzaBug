<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// redirect to dashboard if logged in, else login
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
?>
