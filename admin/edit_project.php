<?php
require __DIR__ . '/../includes/auth.php';
require_admin();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/project_form.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM projects WHERE id = ?');
$stmt->execute([$id]);
$project = $stmt->fetch();
if (!$project) {
    header('Location: ../project.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    [$project, $error] = read_project_form($project['image_path']);
    if (!$error) {
        $stmt = $conn->prepare('UPDATE projects SET title = ?, description = ?, image_path = ?, more_link = ? WHERE id = ?');
        $stmt->execute([$project['title'], $project['description'], $project['image_path'], $project['more_link'], $id]);
        header('Location: ../project.php');
        exit();
    }
}
show_project_form('Edit Project', 'Update Project', $project, $error);
