<?php
require __DIR__ . '/../includes/db.php';

// change these before running once
$username = 'admin';
$plainPassword = 'ChangeMe!123';

$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, "admin")');
$stmt->bind_param('ss', $username, $hash);
$stmt->execute();

echo "Admin user created. Delete this file now.";
admin