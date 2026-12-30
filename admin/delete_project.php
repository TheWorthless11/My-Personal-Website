<?php
require __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    require __DIR__ . '/../includes/db.php';
    $stmt = $conn->prepare('DELETE FROM projects WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
}

header('Location: ../project.php');
exit();
