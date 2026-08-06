<?php
// =====================================================
// AWAKEN NATION - RESEED SAMPLE MEMBER
// Run once: http://localhost/awaken nation/reseed.php
// Sets demo member password to "password123"
// =====================================================
require_once __DIR__ . '/config.php';

try {
    $conn = getConnection();
    $hash = password_hash('password123', PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO members (full_name, email, password) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE password = VALUES(password)");
    $fullName = 'Demo Member';
    $email = 'member@awakennation.org';
    $stmt->bind_param('sss', $fullName, $email, $hash);
    $stmt->execute();
    echo "<h2 style='font-family:Arial'>✅ Sample member reset successfully!</h2>";
    echo "<p style='font-family:Arial'>Email: <strong>member@awakennation.org</strong></p>";
    echo "<p style='font-family:Arial'>Password: <strong>password123</strong></p>";
    echo "<p style='font-family:Arial'><a href='portal.html'>Go to Member Portal</a></p>";
} catch (Exception $e) {
    echo "<p style='font-family:Arial;color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    // If members table doesn't exist, alert to run setup first
}

