<?php
// Member registration handler
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? 'other');
    $dob = trim($_POST['date_of_birth'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $occupation = trim($_POST['occupation'] ?? '');

    // Validation
    if ($fullName === '' || $email === '' || $password === '') {
        respond(false, 'Please fill in all required fields.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(false, 'Please provide a valid email address.');
    }

    if (strlen($password) < 6) {
        respond(false, 'Password must be at least 6 characters long.');
    }

    if (!in_array($gender, ['male', 'female', 'other'])) {
        $gender = 'other';
    }

    $dobValue = ($dob === '') ? null : $dob;

    try {
        $conn = getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO members
            (full_name, email, password, phone, role, gender, date_of_birth, address, city, occupation)
            VALUES (?, ?, ?, ?, 'member', ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssssss', $fullName, $email, $hash, $phone, $gender, $dobValue, $address, $city, $occupation);
        $stmt->execute();

        // Auto-login after registration
        $memberId = $stmt->insert_id;
        session_start();
        $_SESSION['member_id'] = $memberId;
        $_SESSION['member_name'] = $fullName;
        $_SESSION['member_email'] = $email;
        $_SESSION['member_role'] = 'member';

        respond(true, 'Registration successful! Welcome, ' . $fullName . '.', [
            'name' => $fullName,
            'email' => $email,
            'role' => 'member'
        ]);
    } catch (mysqli_sql_exception $e) {
        // Duplicate email
        if ($e->getCode() === 1062) {
            respond(false, 'An account with this email already exists. Please login instead.');
        }
        respond(false, 'Database error: ' . $e->getMessage());
    }
} else {
    respond(false, 'Invalid request method.');
}

