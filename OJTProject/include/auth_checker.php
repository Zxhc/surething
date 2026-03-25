<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check kung naka-login (Consistency check sa session name)
if (!isset($_SESSION['user_id'])) {
    header("Location: /OJTProject/index.php");
    exit(); 
}

// Session Timeout Logic (1 hour)
$timeout = 3600; 
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: /OJTProject/index.php");
    exit();
}
$_SESSION['last_activity'] = time(); 

// OPTIONAL: I-set ang position variable para madaling tawagin sa buong page
$user_role = $_SESSION['position'] ?? 'Staff';
?>