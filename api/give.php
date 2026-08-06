<?php
// Giving / Donation handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $type = trim($_POST['giving_type'] ?? 'Offerings');
    $amount = floatval($_POST['amount'] ?? 0);
    $method = trim($_POST['payment_method'] ?? '');

    if ($name === '' || $email === '') {
        respond(false, 'Please fill in all required fields.');
    }

    if ($amount <= 0) {
        respond(false, 'Please enter a valid amount.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO donations (full_name, email, giving_type, amount, payment_method) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssds', $name, $email, $type, $amount, $method);
        $stmt->execute();
        respond(true, 'Thank you for your generous giving! Your donation has been recorded.');
    } catch (mysqli_sql_exception $e) {
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

