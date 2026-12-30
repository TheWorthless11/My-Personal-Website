<?php
// Saves a contact form message. js/contact.js shows "Message sent!" when the reply contains "success".
ini_set('display_errors', '0');
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Please use the contact form.');
}

$fields = [];
foreach (['name' => 255, 'email' => 255, 'service' => 255, 'message' => 5000] as $field => $maxLength) {
    $value = $_POST[$field] ?? '';
    $value = is_string($value) ? trim($value) : '';
    if ($value === '' || strlen($value) > $maxLength) {
        http_response_code(400);
        exit('Please check the form.');
    }
    $fields[$field] = $value;
}

if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please check your email.');
}

// People can't see the "website" field, so only spam bots fill it in.
if (!empty($_POST['website'])) {
    http_response_code(400);
    exit('Please check the form.');
}

try {
    require __DIR__ . '/includes/db.php';
    require __DIR__ . '/includes/rate_limit.php';
    if (is_rate_limited($conn, 'contact', 5)) {
        http_response_code(429);
        exit('Try again later');
    }
    $stmt = $conn->prepare('INSERT INTO contact_form (name, email, service, message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$fields['name'], $fields['email'], $fields['service'], $fields['message']]);
    record_attempt($conn, 'contact');
    echo 'success';
} catch (PDOException $e) {
    error_log('Contact form: ' . $e->getMessage());
    http_response_code(500);
    echo 'Error! Try again';
}
