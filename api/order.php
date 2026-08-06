<?php
// Store order handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $method = trim($_POST['payment_method'] ?? '');
    $order_details = trim($_POST['order_details'] ?? '');

    if ($name === '' || $phone === '' || $address === '') {
        respond(false, 'Please fill in all required fields.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO store_orders (full_name, phone, address, payment_method, order_details) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $name, $phone, $address, $method, $order_details);
        $stmt->execute();
        respond(true, 'Order placed successfully! We will contact you to confirm delivery.');
    } catch (mysqli_sql_exception $e) {
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

