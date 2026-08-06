<?php
// Member portal login handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        respond(false, 'Please enter your email and password.');
    }

    try {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id, full_name, email, password, role FROM members WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $member = $result->fetch_assoc();
            if (password_verify($password, $member['password'])) {
                session_start();
                $_SESSION['member_id'] = $member['id'];
                $_SESSION['member_name'] = $member['full_name'];
                $_SESSION['member_email'] = $member['email'];
                $_SESSION['member_role'] = $member['role'];
                respond(true, 'Login successful! Welcome back.', [
                    'name' => $member['full_name'],
                    'email' => $member['email'],
                    'role' => $member['role']
                ]);
            } else {
                respond(false, 'Invalid email or password.');
            }
        } else {
            respond(false, 'Invalid email or password.');
        }
    } catch (mysqli_sql_exception $e) {
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

