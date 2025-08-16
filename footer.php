<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "bakery";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        
        if ($stmt->execute()) {
            echo "<script>alert('Subscription successful!');</script>";
        } else {
            echo "<script>alert('Error occurred. Please try again.');</script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Invalid email address!');</script>";
    }
}
$conn->close();
?>
<footer class="bg-gray-800 text-white py-8">
<div class="max-w-screen-xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

<!-- About Us Section -->
<div>
<h3 class="text-lg font-semibold mb-4">About Us</h3>
<p class="text-gray-400 text-sm">Sweet Treats Bakery offers freshly baked goods made from the finest ingredients. We take pride in delivering delicious, high-quality treats for all occasions.</p>
</div>

<!-- Quick Links Section -->
<div>
<h3 class="text-lg font-semibold mb-4">Quick Links</h3>
<ul>
<li><a href="#menu" class="text-gray-400 hover:text-white">Menu</a></li>
<li><a href="#order" class="text-gray-400 hover:text-white">Order Now</a></li>
<li><a href='contact.php' class="text-gray-400 hover:text-white">Contact Us</a></li>
<li><a href='about.php' class="text-gray-400 hover:text-white">About</a></li>
</ul>
</div>

<!-- Contact Section -->
<div>
<h3 class="text-lg font-semibold mb-4">Contact Us</h3>
<ul>
<li class="text-gray-400 text-sm">Phone: 91+ 8610216568</li>
<li class="text-gray-400 text-sm">Email: cakeboss@gmail.com</li>
<li class="text-gray-400 text-sm">Address: St.Joseph's College Of Arts & Science, Cuddalore-1</li>
</ul>
</div>

<!-- Newsletter Section -->
<div>
<h3 class="text-lg font-semibold mb-4">Newsletter</h3>
<p class="text-gray-400 text-sm mb-4">Subscribe to our newsletter for the latest updates, special offers, and delicious recipes!</p>
<form class="flex">
<form method="POST" class="flex bg-white p-4 rounded-lg shadow-lg">
        <input type="email" name="email" placeholder="Enter your email" required
               class="px-4 py-2 rounded-l-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 focus:outline-none">
            Subscribe
        </button>
    </form>
</div>
</div>

<!-- Bottom Footer -->
<div class=" py-4 text-center">
<p class="text-sm text-gray-400">© 2025 Cake Boss. All rights reserved.</p>
<div class="mt-4">
<a href="#" class="text-gray-400 hover:text-white mx-2">Privacy Policy</a>
<a href="#" class="text-gray-400 hover:text-white mx-2">Terms of Service</a>
<a href="#" class="text-gray-400 hover:text-white mx-2">Site Map</a>
</div>
</div>
</footer>