<?php
// Testimony submission handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $testimony = trim($_POST['testimony'] ?? '');

    if ($name === '' || $testimony === '') {
        respond(false, 'Please provide your name and testimony.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO testimonies (name, testimony) VALUES (?, ?)");
        $stmt->bind_param('ss', $name, $testimony);
        $stmt->execute();
        respond(true, 'Thank you for sharing your testimony! God is truly amazing.');
    } catch (mysqli_sql_exception $e) {
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

