<?php
include '../includes/db.php';
include '../includes/auth.php';

if (!isAdmin()) {
    header("Location: ../project.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $more_link = $_POST['more_link'];

    // Handle image upload
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "sample/";
$imagePath = $targetDir . basename($_FILES["image"]["name"]);
move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $imagePath);

    }

    $stmt = $conn->prepare("INSERT INTO projects (title, description, image_path, more_link) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $imagePath, $more_link);
    $stmt->execute();
    header("Location: ../project.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/portfolio/css/style.css">
    <title>Document</title>
</head>
<body>
    <div class="admin-form-container">
    <h2>Add New Project</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Project Title" required><br>
    <textarea name="description" placeholder="Project Description" required></textarea><br>

    <!-- Custom file input -->
            <label class="custom-file-upload">
                <input type="file" name="image" accept="image/*" required>
                Upload Image
            </label><br>

        <input type="text" name="more_link" placeholder="More Link (optional)"><br>
    <button type="submit">Add Project</button>
</form>
</div>
</body>
</html>

