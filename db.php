<?php
// Database configuration
$host = "localhost"; // Database host (usually localhost)
$db_name = "bakery"; // Database name
$username = "root"; // Database username
$password = ""; // Database password (leave empty for XAMPP/WAMP)

// Create a connection
$conn = new mysqli($host, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Session configuration
session_start();

?>
