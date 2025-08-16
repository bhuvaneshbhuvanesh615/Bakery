<?php
session_start(); // Start session to manage cart and success messages

// Handle "Add to Cart" functionality
if (isset($_POST['add_to_cart'])) {
    $cake_id = $_POST['cake_id'];
    $cake_name = $_POST['cake_name'];
    $cake_price = $_POST['cake_price'];
    $cake_image = $_POST['cake_image'];
    $quantity = $_POST['quantity'];
    $size = $_POST['size'];

    // If the cart session is not set, create an empty array
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if the cake already exists in the cart
    $exists = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['cake_id'] == $cake_id && $item['size'] == $size) {
            $item['quantity'] += $quantity; // If cake exists, increase quantity
            $exists = true;
            break;
        }
    }

    // If the cake doesn't exist in the cart, add it
    if (!$exists) {
        $_SESSION['cart'][] = [
            'cake_id' => $cake_id,
            'cake_name' => $cake_name,
            'cake_price' => $cake_price,
            'cake_image' => $cake_image,
            'quantity' => $quantity,
            'size' => $size
        ];
    }

    // Set a success message
    $_SESSION['success_message'] = "Item added to cart successfully!";
    
    // Redirect to prevent form resubmission
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<?php
include('header.php')
?>
<body class="bg-gray-50">
<div class="container mx-auto p-8">
    <h2 class="text-3xl font-semibold text-gray-800 mb-10">Your Cart</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
        <?php
        if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
            $total_price = 0;
            $top_selling = [];
            foreach ($_SESSION['cart'] as $item) {
                $item_total = $item['cake_price'] * $item['quantity'];
                $total_price += $item_total;
                $label = '';

                if ($item['quantity'] > 5) {
                    $label = '<span class="text-sm bg-red-500 text-white px-2 py-1 rounded">Highly Bought Cake</span>';
                    $top_selling[] = $item;
                } elseif ($item['cake_price'] > 1000) {
                    $label = '<span class="text-sm bg-yellow-500 text-white px-2 py-1 rounded">Premium Cake</span>';
                }

                echo '<div class="bg-white p-6 rounded-lg shadow-xl">'
                    . '<img src="./admin/uploads/' . $item['cake_image'] . '" alt="' . $item['cake_name'] . '" class="w-full h-48 object-cover rounded-lg mb-4">'
                    . '<h3 class="text-2xl font-semibold text-gray-800">' . $item['cake_name'] . ' ' . $label . '</h3>'
                    . '<p class="text-gray-600 mt-2">Size: ' . $item['size'] . '</p>'
                    . '<div class="flex items-center justify-between mt-4">'
                    . '<span class="text-lg font-semibold text-gray-900">Rs: ' . $item['cake_price'] . '</span>'
                    . '<span class="text-gray-600">x' . $item['quantity'] . '</span>'
                    . '</div>'
                    . '<div class="mt-2 text-gray-900">Total: Rs: ' . $item_total . '</div>'
                    . '</div>';
            }
            echo '<div class="mt-6 text-2xl font-semibold text-gray-900">Total Price: Rs: ' . $total_price . '</div>';
        } else {
            echo '<p class="text-gray-600">Your cart is empty.</p>';
        }
        ?>
    </div>

    <?php if (!empty($top_selling)): ?>
    <div class="mt-16">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">Top Selling Cakes</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
            <?php foreach ($top_selling as $cake): ?>
                <div class="bg-white p-6 rounded-lg shadow-xl">
                    <img src="./admin/uploads/<?php echo $cake['cake_image']; ?>" alt="<?php echo $cake['cake_name']; ?>" class="w-full h-48 object-cover rounded-lg mb-4">
                    <h3 class="text-2xl font-semibold text-gray-800"><?php echo $cake['cake_name']; ?></h3>
                    <p class="text-gray-600 mt-2">Size: <?php echo $cake['size']; ?></p>
                    <p class="text-lg font-semibold text-gray-900">Rs: <?php echo $cake['cake_price']; ?></p>
                    <p class="text-sm bg-red-500 text-white px-2 py-1 rounded mt-2">Highly Bought Cake</p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="mt-12 flex justify-end">
        <a href="cakes.php" class="bg-gradient-to-r from-red-600 to to-red-400 text-white py-3 px-8 rounded-lg text-xl">Add More</a><br>
        &nbsp;
        <a href="checkout.php" class="bg-gradient-to-r from-green-600 to-green-400 text-white py-3 px-8 rounded-lg text-xl">Proceed to Checkout</a>
    </div>
</div>

<footer class="bg-gray-800 py-6 mt-16">
    <div class="container mx-auto text-center text-white">
        <p>&copy; 2025 Cake Boss. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
