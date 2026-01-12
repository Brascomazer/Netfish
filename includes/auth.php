<?php
// includes/auth.php - authentication helpers
// Assumptions:
// - `user` table exists with columns: id, username, email, password, is_admin
// - `password` column stores password hashes made by password_hash()

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function getUserByUsernameOrEmail($identifier)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM `user` WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$identifier, $identifier]);
    return $stmt->fetch();
}

function loginUser($identifier, $password)
{
    $user = getUserByUsernameOrEmail($identifier);
    if (!$user) {
        return false;
    }

    // If the passwords in your DB are stored as plain text (not recommended),
    // change the check below to: if ($user['password'] === $password) { ... }
    if (password_verify($password, $user['password'])) {
        // successful login
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['is_admin'] = (int)($user['is_admin'] ?? 0);
        return true;
    }

    return false;
}

function logoutUser()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        setcookie(session_name(), '', time() - 42000, '/');
        session_destroy();
    }
}

function getCurrentUser()
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, username, email, is_admin FROM `user` WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function isLoggedIn()
{
    return !empty($_SESSION['user_id']);
}

function require_login()
{
    if (!isLoggedIn()) {
        header('Location: /Netfish/login.php');
        exit;
    }
}

function require_admin()
{
    require_login();
    if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
        // not authorized
        header('Location: /Netfish/index.php');
        exit;
    }
}
