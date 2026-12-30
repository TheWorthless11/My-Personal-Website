<?php
require __DIR__ . '/../includes/auth.php';
require_admin();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/project_form.php';

$project = [];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    [$project, $error] = read_project_form(null);
    if (!$error) {
        $stmt = $conn->prepare('INSERT INTO projects (title, description, image_path, more_link) VALUES (?, ?, ?, ?)');
        $stmt->execute([$project['title'], $project['description'], $project['image_path'], $project['more_link']]);
        header('Location: ../project.php');
        exit();
    }
}
show_project_form('Add New Project', 'Add Project', $project, $error);
