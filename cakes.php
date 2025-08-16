<?php
// Database connection
$host = 'localhost';
$dbname = 'bakery';
$username = 'root';
$password = '';
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

// Fetch cakes from the database
$sql = "SELECT * FROM cakes";
$result = $conn->query($sql);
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
<?php
include('header.php');
?>
</header>
<main>

<div class="container mx-auto p-8">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
<?php
if ($result->num_rows > 0) {
// Output each cake as a product card
while($row = $result->fetch_assoc()) {
$imagePath = './admin/uploads/' . $row['image']; // Assuming image is stored in 'uploads' folder
echo '
<div class="bg-gray-100 p-6 rounded-lg shadow-lg">
<img src="' . $imagePath . '" alt="' . $row['name'] . '" class="w-full h-48 object-cover rounded-lg">
<h3 class="mt-4 text-xl font-semibold text-gray-800">' . $row['name'] . '</h3>
<p class="text-gray-600 mt-2">' . $row['description'] . '</p>
<span class="price-display block mt-4 text-lg font-semibold text-gray-900">Rs: ' . $row['price'] . '</span>

<!-- Add to Cart Button -->
<div class="mt-4">
<form action="cart.php" method="POST" onchange="updatePrice(this)">
<input type="hidden" name="cake_id" value="' . $row['id'] . '">
<input type="hidden" name="cake_name" value="' . $row['name'] . '">
<input type="hidden" name="cake_price" value="' . $row['price'] . '">
<input type="hidden" name="final_price" value="' . $row['price'] . '">
<input type="hidden" name="cake_image" value="' . $row['image'] . '">
<input type="number" name="quantity" value="1" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-lg" min="1">
<select name="size" class="mt-1 block w-full p-2.5 border border-gray-300 rounded-lg">
<option value="Half-Cake">Half-Cake</option>
<option value="1kg">1kg</option>
<option value="2kg">2kg</option>
<option value="3kg">3kg</option>
<option value="5kg">5kg</option>
</select>
<button type="submit" name="add_to_cart" class="mt-3 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Add to Cart</button>
</form>
</div>
</div>';
}
} 
else 
{
echo '<p>No cakes available.</p>';
}
?>
</div>
</div>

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
<script>
function updatePrice(formElement) {
    const basePrice = parseFloat(formElement.querySelector('input[name="cake_price"]').value);
    const size = formElement.querySelector('select[name="size"]').value;
    const priceDisplay = formElement.querySelector('.price-display');
    const priceInput = formElement.querySelector('input[name="final_price"]');
    
    let multiplier = 1;
    switch(size) {
        case 'Half-Cake':
            multiplier = 0.6;
            break;
        case '1kg':
            multiplier = 1;
            break;
        case '2kg':
            multiplier = 1.8;
            break;
        case '3kg':
            multiplier = 2.6;
            break;
        case '5kg':
            multiplier = 4;
            break;
    }
    
    const finalPrice = basePrice * multiplier;
    priceDisplay.textContent = 'Rs: ' + finalPrice.toFixed(2);
    priceInput.value = finalPrice;
}
</script>
</body>
</html>
