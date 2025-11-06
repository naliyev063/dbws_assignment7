<?php
// Database connection for Constructor University (naliyev)
$DB_HOST = 'localhost';
$DB_USER = 'naliyev';
$DB_PASS = '6D5qmyRJEZCDR6Ni';
$DB_NAME = 'db_naliyev';

// Connect to MariaDB
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check for connection error
if ($conn->connect_error) {
  http_response_code(500);
  die('Database connection failed: ' . htmlspecialchars($conn->connect_error));
}

// Set UTF-8 encoding
$conn->set_charset('utf8mb4');
?>
