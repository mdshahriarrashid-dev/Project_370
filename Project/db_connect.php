<?php
// ============================================
// Database Connection Configuration
// ============================================
// NOTE: Your teammate will modify these values
// to match the actual database setup.
// ============================================

$db_host = "localhost";
$db_user = "root";           // Change to actual username
$db_pass = "";               // Change to actual password
$db_name = "YOUR_DATABASE_NAME"; // Change to actual database name

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8mb4");
?>
