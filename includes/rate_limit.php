<?php
// Limits how often one visitor can do something. Entries are deleted after 10 minutes.
function is_rate_limited(PDO $conn, string $action, int $max): bool {
    $conn->prepare('DELETE FROM rate_limits WHERE time < ?')->execute([time() - 600]);
    $stmt = $conn->prepare('SELECT COUNT(*) FROM rate_limits WHERE action = ? AND ip = ?');
    $stmt->execute([$action, $_SERVER['REMOTE_ADDR']]);
    return $stmt->fetchColumn() >= $max;
}

function record_attempt(PDO $conn, string $action): void {
    $conn->prepare('INSERT INTO rate_limits (action, ip, time) VALUES (?, ?, ?)')
        ->execute([$action, $_SERVER['REMOTE_ADDR'], time()]);
}
