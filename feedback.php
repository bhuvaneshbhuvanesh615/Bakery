<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bakery");

// Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$rating = intval($_POST['rating']);
$message = $conn->real_escape_string($_POST['feedback']);

// Insert query
$sql = "INSERT INTO feedback (name, email, rating, message) VALUES ('$name', '$email', '$rating', '$message')";

if ($conn->query($sql) === TRUE) {
echo "<script>alert('Feedback submitted successfully!'); window.location.href='index.php';</script>";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bakery Feedback</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
body {
background-image: url('https://source.unsplash.com/1600x900/?bakery');
background-size: cover;
background-position: center;
}
</style>
</head>
<?php include('header.php'); ?>
<header class="bg-gray-900 text-white py-6 text-center shadow-lg">
<h1 class="text-4xl font-bold">CaKe Boss</h1>
<p class="text-lg">Baking Happiness, One Treat at a Time</p>
</header>

<body class="bg-pink-100 bg-opacity-80 flex items-center justify-center min-h-screen">
<div class="flex items-center justify-center min-h-screen w-full">
<div class="bg-white p-8 rounded-lg shadow-lg max-w-lg w-full backdrop-blur-md bg-opacity-90">
<h2 class="text-3xl font-bold text-center text-blue-600 mb-4">We Value Your Feedback!</h2>
<p class="text-gray-600 text-center mb-6">Let us know how we can improve.</p>
<form action="" method="POST" class="space-y-4">
<div>
<label class="block text-gray-700 font-medium">Name</label>
<input type="text" name="name" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400" placeholder="Your Name" required>
</div>
<div>
<label class="block text-gray-700 font-medium">Email</label>
<input type="email" name="email" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400" placeholder="Your Email" required>
</div>
<div>
<label class="block text-gray-700 font-medium">Rating</label>
<select name="rating" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
<option value="1">⭐ 1 - Poor</option>
<option value="2">⭐⭐ 2 - Fair</option>
<option value="3">⭐⭐⭐ 3 - Good</option>
<option value="4">⭐⭐⭐⭐ 4 - Very Good</option>
<option value="5">⭐⭐⭐⭐⭐ 5 - Excellent</option>
</select>
</div>
<div>
<label class="block text-gray-700 font-medium">Feedback</label>
<textarea name="feedback" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400" rows="4" placeholder="Your feedback..." required></textarea>
</div>
<button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-gray-500 transition">Submit Feedback</button>
</form>
</div>
</div>
</body>
</html>
