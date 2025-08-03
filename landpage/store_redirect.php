<?php
session_start();

if (isset($_GET['return_url'])) {
    $_SESSION['redirect_after_login'] = $_GET['return_url'];
}

// Redirect to login page
header("Location: web_login.php");
exit();
?>