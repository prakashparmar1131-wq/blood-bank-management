<?php
// Run ONCE in the browser (localhost/blood_bank_management/setup.php) to create the admin user.
// Then DELETE this file.
require_once 'config/db.php';
$exists = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($exists) {
    die('Admin already exists. Please delete setup.php.');
}
$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
echo 'Admin created. Username: admin | Password: admin123 &mdash; <a href="login.php">Login</a>. Now delete setup.php.';
