<?php
// auth/login.php - processes POSTed login form
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /Netfish/login.php');
    exit;
}

$identifier = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($identifier === '' || $password === '') {
    $_SESSION['login_error'] = 'Vul gebruikersnaam en wachtwoord in.';
    header('Location: /Netfish/login.php');
    exit;
}

if (loginUser($identifier, $password)) {
    // redirect to admin overview when admin, otherwise home
    if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
        header('Location: /Netfish/admin/manage.php');
    } else {
        header('Location: /Netfish/index.php');
    }
    exit;
} else {
    $_SESSION['login_error'] = 'Ongeldige gebruikersnaam of wachtwoord.';
    header('Location: /Netfish/login.php');
    exit;
}
