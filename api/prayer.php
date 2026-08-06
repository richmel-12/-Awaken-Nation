<?php
// Prayer request handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $category = trim($_POST['category'] ?? 'Personal');
    $request = trim($_POST['request'] ?? '');
    $privacy = trim($_POST['privacy'] ?? 'private');

    if ($name === '' || $request === '') {
        respond(false, 'Please provide your name and prayer request.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO prayer_requests (name, email, category, request, privacy) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $name, $email, $category, $request, $privacy);
        $stmt->execute();
        respond(true, 'Thank you! Your prayer request has been received. We are praying with you.');
    } catch (mysqli_sql_exception $e) {
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

