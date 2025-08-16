<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Check if the user exists
$query = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
$user = $result->fetch_assoc();
if (password_verify($password, $user['password'])) {

// Set session variables
$_SESSION['username'] = $user['username'];
$_SESSION['user_id'] = $user['id'];
echo "<script>alert('Login successful!'); window.location.href='index.php';</script>";
} else {
echo "<script>alert('Invalid password! Please try again.');</script>";
}
} else {
echo "<script>alert('No account found with that email!');</script>";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cake Boss</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100" style="background-image: url(./images/background3.jpg); height:100vh; background-repeat:no-repeat; background-size:cover">
<div class="flex justify-center items-center h-screen">
<form method="POST" action="" class="bg-white shadow-md rounded px-8 pt-6 pb-8 w-full max-w-sm rounded-md">
<h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
<div class="mb-4">
<label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
<input type="email" name="email" required class="bg-gray-50 border border-gray-300 rounded w-full p-2">
</div>
<div class="mb-6">
<label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
<input type="password" name="password" required class="bg-gray-50 border border-gray-300 rounded w-full p-2">
</div>
<button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded w-full">Login</button>
<p class="text-center text-sm mt-4">Don't have an account? <a href="signup.php" class="text-blue-500">Sign Up</a></p>
</form>
</div>
</body>
</html>
