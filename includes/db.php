<?php
// includes/db.php - simple PDO connection helper
// Assumption: MySQL with database name 'netfish'. Update credentials in includes/config.php if different.

$config = require __DIR__ . '/config.php';

function getPDO()
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $cfg = require __DIR__ . '/config.php';
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $cfg['db_host'], $cfg['db_name']);

    try {
        $pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        // In development you may want to see the error; in production log it and show generic message
        die('Database connection failed: ' . $e->getMessage());
    }

    return $pdo;
}

// expose $pdo variable for simple includes
$pdo = getPDO();
