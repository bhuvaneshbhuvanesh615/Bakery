<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$hashed_password = password_hash($password, PASSWORD_DEFAULT); // Secure password hashing

// Check if the email is already registered
$query = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
echo "<script>alert('Email already registered! Please login.'); window.location.href='login.php';</script>";
} else {

// Insert new user into the database
$query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
if ($conn->query($query)) {
echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
} else {
echo "Error: " . $conn->error;
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - Cake Boss</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100" style="background-image: url(./images/background.jpg); height:100vh; background-repeat:no-repeat; background-size:cover">
<div class="flex justify-center items-center h-screen">
<form method="POST" action="" class="bg-white bg-opacity-70 shadow-md rounded px-8 pt-6 pb-8 w-full max-w-sm">
<h2 class="text-2xl font-bold mb-6 text-center">Sign Up</h2>
<div class="mb-4">
<label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
<input type="text" name="username" required class="bg-gray-50 border border-gray-300 rounded w-full p-2">
</div>
<div class="mb-4">
<label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
<input type="email" name="email" required class="bg-gray-50 border border-gray-300 rounded w-full p-2">
</div>
<div class="mb-6">
<label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
<input type="password" name="password" required class="bg-gray-50 border border-gray-300 rounded w-full p-2">
</div>
<button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded w-full">Sign Up</button>
<p class="text-center text-sm mt-4">Already have an account? <a href="login.php" class="text-blue-500">Login</a></p>
</form>
</div>
</body>
</html>
