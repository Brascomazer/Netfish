<?php
// scripts/seed.php - run from command line or browser once to create a demo admin user
// Usage (CLI): php scripts/seed.php
if (php_sapi_name() !== 'cli') {
    echo "This script is intended to be run from the CLI.\n";
}

require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

$adminUsername = 'mboRijnland';
$adminPassword = '2c4s#';
$adminEmail = 'admin@example.local';

// Check if admin exists
$stmt = $pdo->prepare('SELECT id FROM `user` WHERE username = ? LIMIT 1');
$stmt->execute([$adminUsername]);
$exists = $stmt->fetch();

if ($exists) {
    echo "Admin user already exists (id={$exists['id']}).\n";
    exit;
}

$hash = password_hash($adminPassword, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO `user` (username,email,password,is_admin) VALUES (?,?,?,1)');
$stmt->execute([$adminUsername, $adminEmail, $hash]);

echo "Admin user created: {$adminUsername}\n";
