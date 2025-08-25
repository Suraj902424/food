<?php
session_start();

// Validate and sanitize inputs
$id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

// If invalid data, redirect back
if ($id <= 0 || $price <= 0 || empty($name)) {
    header("Location: products.php?error=invalid");
    exit;
}

// Prepare item array
$item = [
    'id' => $id,
    'name' => $name,
    'price' => $price,
    'quantity' => $quantity
];

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check if item already exists and update quantity
$found = false;
foreach ($_SESSION['cart'] as &$cartItem) {
    if ($cartItem['id'] == $id) {
        $cartItem['quantity'] += $quantity;
        $found = true;
        break;
    }
}
unset($cartItem); // Good practice when using reference in foreach

if (!$found) {
    $_SESSION['cart'][] = $item;
}

// Redirect to cart page
header("Location: cart.php");
exit;
