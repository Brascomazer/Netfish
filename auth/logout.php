<?php
// auth/logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/auth.php';
logoutUser();
header('Location: /Netfish/index.php');
exit;
