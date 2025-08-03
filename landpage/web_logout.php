<?php
session_start();

// Unset all session variables


// Destroy the session
session_destroy();

// Redirect to login page (change this if your login page has a different name)
header("Location: web_login.php");
exit;
?>
