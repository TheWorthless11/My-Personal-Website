<?php
// Inbox for messages sent from the contact page.
require __DIR__ . '/../includes/auth.php';
require_admin();
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $stmt = $conn->prepare('DELETE FROM contact_form WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    header('Location: messages.php');
    exit();
}

$messages = $conn->query('SELECT * FROM contact_form ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/fireflies.css">
    <title>Messages</title>
</head>
<body>
<?php include __DIR__ . '/../includes/fireflies.php'; ?>
<main class="inbox">
    <nav class="inbox-nav">
        <a href="../project.php">Projects</a>
        <a href="add_project.php">Add project</a>
        <a href="../logout.php">Log out</a>
    </nav>
    <h1>Messages (<?= count($messages) ?>)</h1>
    <?php if (!$messages): ?>
        <p class="inbox-empty">No messages yet. Messages from your contact page will show up here.</p>
    <?php endif; ?>
    <?php foreach ($messages as $m): ?>
    <article class="inbox-message">
        <header>
            <h2><?= htmlspecialchars($m['name']) ?></h2>
            <time datetime="<?= str_replace(' ', 'T', $m['time']) ?>Z"><?= $m['time'] ?> UTC</time>
        </header>
        <p class="inbox-meta"><?= htmlspecialchars($m['email']) ?></p>
        <p class="inbox-meta">Looking for: <?= htmlspecialchars($m['service']) ?></p>
        <p class="inbox-text"><?= htmlspecialchars($m['message']) ?></p>
        <div class="inbox-actions">
            <a href="mailto:<?= rawurlencode($m['email']) ?>">Reply by email</a>
            <form method="post" onsubmit="return confirm('Delete this message? This cannot be undone.')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    </article>
    <?php endforeach; ?>
</main>
<script>
    // Show times in your own time zone.
    document.querySelectorAll('time').forEach(t => {
        t.textContent = new Date(t.dateTime).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' });
    });
</script>
</body>
</html>
