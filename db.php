<?php
// Database connection configuration.
// Set these environment variables on your server when deploying:
// DB_HOST, DB_USER, DB_PASSWORD, DB_NAME
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'muzdan';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    error_log('Database connection failed: ' . $conn->connect_error);
    exit('Database connection is unavailable. Check the local database configuration.');
}

$conn->set_charset('utf8mb4');
?>
