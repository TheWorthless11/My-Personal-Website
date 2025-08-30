<?php
include '../includes/db.php';
include '../includes/auth.php';

if (!isAdmin()) {
    header("Location: ../project.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../project.php");
exit();
?>
