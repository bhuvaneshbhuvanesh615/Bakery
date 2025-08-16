<?php
// Include your database connection file
include('db.php');

// Start the session to get cart data and user details
if (session_status() === PHP_SESSION_NONE) {
session_start();
}


if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
header("Location: index.php"); // Redirect if cart is empty
exit();
}

// Function to generate random receipt number
function generateReceiptNumber() {
return strtoupper(uniqid('RCP', true));
}

// Calculate total price
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $unit_price = $item['cake_price']; // Store the unit price
    $total_price += $unit_price * $item['quantity'];
}

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if this is a resubmission
    if (isset($_SESSION['last_order_id'])) {
        // Redirect to prevent duplicate orders
        header("Location: order_success.php");
        exit();
    }

    // Get user details from session or form
    $user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
    $user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'No Email';
    $user_address = $_POST['address']; // Get address from form

    // Generate receipt details
    $receipt_number = generateReceiptNumber();
    $date = date('Y-m-d H:i:s');

    // Save the order to the database (order table)
    $query = "INSERT INTO orders (receipt_number, user_name, user_email, address, total_price, date) VALUES ('$receipt_number', '$user_name', '$user_email', '$user_address', '$total_price', '$date')";
    mysqli_query($conn, $query);
    
    // Store the receipt number to prevent resubmission
    $_SESSION['last_order_id'] = $receipt_number;

    // Save each cart item to the order_items table
    foreach ($_SESSION['cart'] as $item) {
        $item_name = $item['cake_name'];
        $item_price = $item['cake_price'];
        $item_quantity = $item['quantity']; 
        $query = "INSERT INTO order_items (receipt_number, item_name, item_price, quantity) VALUES ('$receipt_number', '$item_name', '$item_price', '$item_quantity')";
        mysqli_query($conn, $query);
    }

    // Clear the cart after checkout
    unset($_SESSION['cart']);

    // Redirect to a success page or show a success message
    $_SESSION['success_message'] = "Your order has been placed successfully! Receipt Number: $receipt_number";
    header("Location: order_success.php"); // Redirect to order success page
    exit();
}

// Clear the last order ID when loading the checkout page normally
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    unset($_SESSION['last_order_id']);
}
?>

<!doctype html>
<html lang="en">
<head>
<title>Title</title>
<!-- Required meta tags -->
<meta charset="utf-8" />
<meta
name="viewport"
content="width=device-width, initial-scale=1, shrink-to-fit=no"
/>

<!-- Bootstrap CSS v5.2.1 -->
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet"
integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
crossorigin="anonymous"
/>
<link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body>
<header>
<!-- place navbar here -->
</header>
<main>
<div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center z-50" id="checkoutModal">
<div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
<h2 class="text-2xl font-bold text-center text-blue-600">Cake Boss</h2>
<p class="text-sm text-gray-600 text-center">Receipt No: <span id="receiptNumber"><?php echo generateReceiptNumber(); ?></span></p>
<p class="text-sm text-gray-600 text-center">Date: <?php echo date('Y-m-d H:i:s'); ?></p>
<h3 class="mt-4 text-lg font-semibold">Order Summary</h3>
<ul class="mt-2">
<?php foreach ($_SESSION['cart'] as $item): ?>
<li class="flex justify-between mt-2">
<span><?php echo $item['cake_name']; ?> (Qty: <?php echo $item['quantity']; ?>)</span>
<span>Rs: <?php echo $item['cake_price']; ?> x <?php echo $item['quantity']; ?> = Rs: <?php echo $item['cake_price'] * $item['quantity']; ?></span>
</li>
<?php endforeach; ?>
</ul>
<div class="mt-4 text-right font-semibold">
Total: Rs: <?php echo $total_price; ?>
</div>

<form action="checkout.php" method="POST" class="mt-4">
<label for="address" class="block text-sm font-medium text-gray-700">Enter Address:</label>
<textarea id="address" name="address" class="mt-2 w-full p-2.5 border border-gray-300 rounded-lg" rows="3" required></textarea>

<div class="mt-4 flex justify-end">
<button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Confirm Checkout</button>
</div>
</form>

<div class="mt-4 flex justify-end">
<button onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">Download Receipt</button>
<button onclick="closeModal()" class="ml-2 bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">Close</button>
</div>
</div>
</div>

<!-- JavaScript to Close Modal -->
<script>
function closeModal() {
document.getElementById('checkoutModal').style.display = 'none';
}
</script>
<!-- Footer Section -->
<footer class="bg-gray-800 py-6 mt-16">
<div class="container mx-auto text-center text-white">
<p>&copy; 2025 Cake Boss. All rights reserved.</p>
</div>
</footer>


</main>
<footer>
<!-- place footer here -->
</footer>
<!-- Bootstrap JavaScript Libraries -->
<script
src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
crossorigin="anonymous"
></script>
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
crossorigin="anonymous"
></script>
</body>
</html>


