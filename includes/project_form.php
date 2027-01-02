<?php
// Shared by admin/add_project.php and admin/edit_project.php.

// Saves an uploaded picture under a new random name. Returns its path, or null if it isn't a picture.
function save_project_image(array $file): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    $extension = $info ? ($extensions[$info[2]] ?? null) : null;
    if ($extension === null) {
        return null;
    }
    $path = 'sample/projects/' . bin2hex(random_bytes(8)) . '.' . $extension;
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path) ? $path : null;
}

// Reads the submitted form. Returns [project fields, error message].
function read_project_form(?string $currentImage): array {
    $project = ['image_path' => $currentImage];
    foreach (['title', 'description', 'more_link'] as $field) {
        $value = $_POST[$field] ?? '';
        $project[$field] = is_string($value) ? trim($value) : '';
    }
    if ($project['title'] === '' || $project['description'] === '') {
        return [$project, 'Add a title and a description.'];
    }
    if ($project['more_link'] !== '' && !preg_match('#^https?://#i', $project['more_link'])) {
        return [$project, 'The link must start with http:// or https://'];
    }
    $image = $_FILES['image'] ?? null;
    if ($image && $image['error'] !== UPLOAD_ERR_NO_FILE) {
        $path = save_project_image($image);
        if ($path === null) {
            return [$project, 'That image could not be saved. Use a JPG, PNG, GIF or WebP file that is not too large.'];
        }
        $project['image_path'] = $path;
    } elseif (!$currentImage) {
        return [$project, 'Choose an image.'];
    }
    return [$project, ''];
}

function show_project_form(string $heading, string $button, array $project, string $error): void {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/fireflies.css">
    <title><?= $heading ?></title>
</head>
<body>
<?php include __DIR__ . '/fireflies.php'; ?>
    <div class="admin-form-container">
    <h2><?= $heading ?></h2>
    <?php if ($error): ?><p class="admin-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="text" name="title" placeholder="Project Title" value="<?= htmlspecialchars($project['title'] ?? '') ?>" required><br>
    <textarea name="description" placeholder="Project Description" required><?= htmlspecialchars($project['description'] ?? '') ?></textarea><br>
    <label class="custom-file-upload">
        <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp"
            onchange="this.nextElementSibling.textContent = this.files.length ? this.files[0].name : 'Choose Image'">
        <span><?= empty($project['image_path']) ? 'Choose Image' : 'Change Image' ?></span>
    </label><br>
    <input type="text" name="more_link" placeholder="More Link (optional)" value="<?= htmlspecialchars($project['more_link'] ?? '') ?>"><br>
    <button type="submit"><?= $button ?></button>
</form>
    <p class="admin-back"><a href="../project.php">Back to projects</a></p>
</div>
</body>
</html>
<?php
}
