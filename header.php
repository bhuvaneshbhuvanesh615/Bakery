<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['username']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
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
<body class="bg-gray-100">

<!-- Header -->
<header class="bg-white shadow">
<div class="container mx-auto px-6 py-3 flex justify-between items-center">
<h1 class="text-2xl font-bold text-gray-800">CaKe Boss</h1>
<nav class="flex items-center space-x-6">
<a href="index.php" class="text-gray-600 hover:text-gray-800">Home</a>
<a href="about.php" class="text-gray-600 hover:text-gray-800">About</a>
<a href="contact.php" class="text-gray-600 hover:text-gray-800">Contact</a>
<a href="feedback.php" class="text-gray-600 hover:text-gray-800">Feedback</a>

<?php if ($isLoggedIn): ?>
<a href="cakes.php" class="text-gray-600 hover:text-gray-800">Cakes</a>
<a href="checkout.php" class="text-gray-600 hover:text-gray-800">Checkout</a>
<a href="cart.php" class="text-gray-600 hover:text-gray-800">Cart</a>
<span class="text-gray-600">Welcome, <strong><?= htmlspecialchars($username); ?></strong></span>
<a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg">Logout</a>
<?php else: ?>
<a href="login.php" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Login</a>
<a href="signup.php" class="bg-green-500 text-white px-4 py-2 rounded-lg">Sign Up</a>
<?php endif; ?>
</nav>
</div>
</header>
</body>
</html>
