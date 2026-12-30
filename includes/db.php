<?php
// Opens the site's SQLite database as $conn. On first use it is created from sql/setup.sql.
// It holds people's messages, so it must never be downloadable: data/.htaccess blocks it on Apache.
// On a host that doesn't use .htaccess, change this path to a folder outside the public website folder.
$dbFile = __DIR__ . '/../data/portfolio.sqlite';

$conn = new PDO('sqlite:' . $dbFile, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_TIMEOUT => 10,
]);

// setup.sql sets user_version to 1, so 0 means the tables don't exist yet.
if ((int) $conn->query('PRAGMA user_version')->fetchColumn() === 0) {
    $conn->exec('BEGIN IMMEDIATE'); // only one visitor can run the setup
    if ((int) $conn->query('PRAGMA user_version')->fetchColumn() === 0) {
        $conn->exec(file_get_contents(__DIR__ . '/../sql/setup.sql'));
    }
    $conn->exec('COMMIT');
}
