<?php
// Enable error reporting for debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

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

// Ensure session is started only once
if (session_status() == PHP_SESSION_NONE) {
session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>
<a href="index.php">Thankyou<br>Thankyou for your purchasing</a>
</body>
</html>
