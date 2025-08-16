<?php
include('db.php'); // Include database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);

// Validate inputs
if (!empty($name) && !empty($email) && !empty($message)) {
// Prepare and bind
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute())
{
$successMessage = "Message sent successfully!";
} 
else 
{
$errorMessage = "Error sending message. Try again!";
}
$stmt->close();
}
else 
{
$errorMessage = "All fields are required!";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Bakery</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<?php
include('header.php');
?>
<header class="bg-gray-900 text-white py-6 text-center shadow-lg">
<h1 class="text-4xl font-bold">CaKe Boss</h1>
<p class="text-lg">Baking Happiness, One Treat at a Time</p>
</header>
<body class="bg-gray-50">

<br><br><br>
<!-- Contact Section -->
<section class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-md mt-8">
<div class="text-center mb-8">
<h2 class="text-3xl font-bold text-blue-600">Get In Touch</h2><br>
<p class="text-gray-600">Have a question or want to place a custom order? Reach out to us!</p>
</div>

<!-- Display Success or Error Message -->
<?php if (isset($successMessage)) { ?>
<p class="text-green-600 text-center font-semibold"><?php echo $successMessage; ?></p>
<?php } elseif (isset($errorMessage)) { ?>
<p class="text-red-600 text-center font-semibold"><?php echo $errorMessage; ?></p>
<?php } ?>
<div class="grid md:grid-cols-2 gap-8">

<!-- Contact Form -->
<div>
<form action="" method="POST" class="space-y-4">
<div>
<label for="name" class="block text-sm font-medium text-gray-700">Name</label>
<input type="text" id="name" name="name" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" required>
</div>
<div>
<label for="email" class="block text-sm font-medium text-gray-700">Email</label>
<input type="email" id="email" name="email" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" required>
</div>
<div>
<label for="message" class="block text-sm font-medium text-gray-700">Message</label>
<textarea id="message" name="message" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" required></textarea>
</div>

<button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
Send Message
</button>
</form>
</div>

<!-- Contact Details -->
<div>
<h3 class="text-xl font-semibold text-gray-800 mb-4">Our Location</h3>
<p class="text-gray-600 mb-2">123 Bakery Street, Sweet City, BC 98765</p>
<p class="text-gray-600 mb-2">Phone: (123) 456-7890</p>
<p class="text-gray-600 mb-2">Email: contact@bakery.com</p>

<!-- Embed a Google Map -->
<div class="mt-6">
<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d31249.610461734726!2d79.74586899479122!3d11.750864161641795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1738660870088!5m2!1sen!2sin" width="410" height="210" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
</div>
</div>
</section>
</body>
</html>
