<?php
// Creates the admin account, or changes its password if the username already exists.
// Run it in a terminal from the project folder: C:\xampp\php\php.exe admin\create_admin.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}
require __DIR__ . '/../includes/db.php';

function ask(string $question): string {
    echo $question;
    $line = fgets(STDIN);
    if ($line === false) {
        exit("\nCancelled.\n");
    }
    return rtrim($line, "\r\n");
}

do {
    $username = trim(ask('Username: '));
} while ($username === '');

do {
    $email = trim(ask('Email (for password resets): '));
} while (!filter_var($email, FILTER_VALIDATE_EMAIL));

do {
    $password = ask('Password (it shows as you type; at least 12 English letters, numbers or symbols): ');
} while (!preg_match('/^[\x20-\x7e]{12,}$/', $password));

try {
    $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')
        ON CONFLICT(username) DO UPDATE SET email = excluded.email, password = excluded.password, role = 'admin'")
        ->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
} catch (PDOException $e) {
    exit("Could not save the account. Is that email already used by another account?\n");
}
echo "Done. You can now log in as $username.\n";
