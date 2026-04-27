<?php
// Vulnerable: Database credentials exposed
define('DB_HOST', 'localhost');
define('DB_USER', 'quantum_user');
define('DB_PASS', 'Qu4ntum2024!');
define('DB_NAME', 'quantum_core');

// Vulnerable: No prepared statements
function getConnection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
}

// Vulnerable: Debug mode enabled in production
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
?>
