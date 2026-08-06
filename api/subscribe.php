<?php
// Subscribe to newsletter
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(false, 'Please provide a valid email address.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        respond(true, 'Thank you for subscribing! You are now on our mailing list.');
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            respond(false, 'This email is already subscribed.');
        }
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

