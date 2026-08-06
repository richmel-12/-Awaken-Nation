<?php
// =====================================================
// AWAKEN NATION - DATABASE SETUP
// Run this once in browser: http://localhost/awaken nation/setup.php
// =====================================================
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $conn = new mysqli($host, $user, $pass);
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    $sql = file_get_contents(__DIR__ . '/database.sql');
    if ($conn->multi_query($sql)) {
        do {
            // drain results
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    }
    if ($conn->error) {
        die('Setup error: ' . $conn->error);
    }

    // Verify
    $conn->select_db('awaken_nation');
    $res = $conn->query('SHOW TABLES');
    echo "<h2 style='font-family:Arial'>✅ Awaken Nation Database Setup Complete</h2>";
    echo "<p style='font-family:Arial'>Database <strong>awaken_nation</strong> is ready. Tables created:</p><ul style='font-family:Arial'>";
    while ($row = $res->fetch_row()) {
        echo "<li>{$row[0]}</li>";
    }
    echo "</ul>";

    // Test connection via config
    require_once __DIR__ . '/config.php';
    getConnection();
    echo "<p style='font-family:Arial'>✅ config.php connection verified.</p>";

    echo "<p style='font-family:Arial'><a href='index.html'>Go to Homepage</a></p>";
} catch (Exception $e) {
    echo "<p style='font-family:Arial;color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

