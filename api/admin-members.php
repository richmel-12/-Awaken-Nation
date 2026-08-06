<?php
// Admin-only endpoint to fetch all member records
require_once __DIR__ . '/../config.php';

session_start();

// Ensure user is logged in and is an admin
if (!isset($_SESSION['member_id']) || ($_SESSION['member_role'] ?? '') !== 'admin') {
    respond(false, 'Unauthorized. Admin access required.');
}

try {
    $conn = getConnection();
    $result = $conn->query("SELECT id, full_name, email, phone, gender, date_of_birth, address, city, occupation, role, created_at
                            FROM members ORDER BY created_at DESC");
    $members = [];
    while ($row = $result->fetch_assoc()) {
        $members[] = $row;
    }
    respond(true, 'Member data retrieved.', ['members' => $members]);
} catch (mysqli_sql_exception $e) {
    respond(false, 'Database error: ' . $e->getMessage());
}

