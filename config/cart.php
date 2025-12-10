<?php
// Cart management functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

// Initialize cart in session
function initCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

// Add item to cart
function addToCart($productId, $quantity = 1) {
    initCart();
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

// Remove item from cart
function removeFromCart($productId) {
    initCart();
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

// Update cart item quantity
function updateCartQuantity($productId, $quantity) {
    initCart();
    if ($quantity <= 0) {
        removeFromCart($productId);
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

// Get cart items with product details
function getCartItems() {
    initCart();
    
    if (empty($_SESSION['cart'])) {
        return [];
    }
    
    $conn = getDBConnection();
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    
    $stmt = $conn->prepare("SELECT id, title, price, image_path FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param(str_repeat('i', count($productIds)), ...$productIds);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'product' => $row,
            'quantity' => $_SESSION['cart'][$row['id']]
        ];
    }
    
    $stmt->close();
    return $items;
}

// Get cart total
function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    
    foreach ($items as $item) {
        $total += $item['product']['price'] * $item['quantity'];
    }
    
    return $total;
}

// Get cart count
function getCartCount() {
    initCart();
    return array_sum($_SESSION['cart']);
}

// Clear cart
function clearCart() {
    $_SESSION['cart'] = [];
}
?>

