<?php
session_start();
include 'config.php';

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product
$query = "SELECT * FROM products WHERE product_id = $product_id LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "<script>alert('Product not found!'); window.location.href='shop.php';</script>";
    exit();
}

$product = mysqli_fetch_assoc($result);

// Extract filename only (IMPORTANT FIX)
$fullPath = $product['image'];
$productImage = basename($fullPath);  // <-- FIX HERE

// If no image, use placeholder
if (empty($productImage)) {
    $productImage = "no-image.png";
}

$productName  = $product['name'];
$productPrice = floatval($product['price']);

// Initialize cart
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['quantity'] += 1;
} else {
    $_SESSION['cart'][$product_id] = [
        'id'       => $product['product_id'],
        'name'     => $productName,
        'price'    => $productPrice,
        'image'    => $productImage,
        'quantity' => 1
    ];
}

header("Location: cart.php");
exit();
?>
