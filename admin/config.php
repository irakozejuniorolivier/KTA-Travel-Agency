<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'rwandago_kta_users');
define('DB_PASS', '@Travel1234');
define('DB_NAME', 'rwandago_kta');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
?>
