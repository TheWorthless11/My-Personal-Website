<?php
include '../includes/db.php';
include '../includes/auth.php';

if (!isAdmin()) {
    header("Location: ../project.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$project = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $more_link = $_POST['more_link'];

    // Optional image update
    $imagePath = $project['image_path'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../uploads/";
        $imagePath = $targetDir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);
    }

    $stmt = $conn->prepare("UPDATE projects SET title = ?, description = ?, image_path = ?, more_link = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $title, $description, $imagePath, $more_link, $id);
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
    <link rel="stylesheet" href="/project/css/style.css">
    <title>Document</title>
</head>
<body>
    <div class="admin-form-container">
    <h2>Edit Project</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?php echo $project['title']; ?>" required><br>
    <textarea name="description" required><?php echo $project['description']; ?></textarea><br>
    <input type="file" name="image" accept="image/*"><br>
    <input type="text" name="more_link" value="<?php echo $project['more_link']; ?>" placeholder="More Link (optional)"><br>
    <button type="submit">Update Project</button>
</form>
</div>
</body>
</html>


