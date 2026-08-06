<?php
// Event registration handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $event = trim($_POST['event_name'] ?? '');
    $guests = intval($_POST['guests'] ?? 1);

    if ($name === '' || $email === '' || $event === '') {
        respond(false, 'Please fill in all required fields.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO event_registrations (full_name, email, event_name, guests) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $name, $email, $event, $guests);
        $stmt->execute();
        respond(true, 'Registration successful! We look forward to seeing you at the event.');
    } catch (mysqli_sql_exception $e) {
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

