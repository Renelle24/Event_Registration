<?php
// ============================================================
// DATABASE CONFIGURATION
// Change these values depending on your setup
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Change to your MySQL username
define('DB_PASS', '');             // Change to your MySQL password
define('DB_NAME', 'Registration'); // Database name

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("<div style='color:red; padding:20px; font-family:monospace;'>
        ❌ Connection Failed: " . $conn->connect_error . "
        <br><br>Make sure MySQL is running and the database <strong>" . DB_NAME . "</strong> exists.
        <br>Run the SQL setup file first: <strong>setup.sql</strong>
    </div>");
}

$conn->set_charset("utf8");
?>
