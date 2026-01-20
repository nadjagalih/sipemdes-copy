<?php
// CRITICAL FIX: Start output buffering
if (!ob_get_level()) {
    ob_start();
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../Module/Config/Env.php";

$_SESSION['NameUser'] = '';
unset($_SESSION['NameUser']);
unset($_SESSION['PassUser']);

session_unset();
session_destroy();

header("location: ../main.php?alert=SignOutTime");
if (isset($db) && $db) {
    mysqli_close($db);
}
