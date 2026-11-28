<?php
// Database configuration
$host = "127.0.0.1";
$user = "root";
$password = ""; // Leave empty for XAMPP default
$database = "salone_lost_found";
$port = 3307; // <--- CHANGED TO 3307

// Create the connection
$conn = mysqli_connect($host, $user, $password, $database, $port);

// Check if the connection was successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set character set to UTF-8 for special characters
mysqli_set_charset($conn, "utf8mb4");
?>