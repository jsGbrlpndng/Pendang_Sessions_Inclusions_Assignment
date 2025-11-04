<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
    session_name('COFFEE_ST_SESSION');
    session_start();
}

$_SESSION['cart'] = $_SESSION['cart'] ?? [];
$_SESSION['user'] = $_SESSION['user'] ?? [
    'is_logged_in' => false,
    'id' => null,
    'email' => null,
    'first_name' => null,
    'last_name' => null,
    'full_name' => 'Guest'
];


function addToCart($productId, $name, $price, $quantity = 1, $image = null, $size = 'Medium') {
    $itemKey = $productId . '_' . strtolower($size);
    $_SESSION['cart'][$itemKey] = isset($_SESSION['cart'][$itemKey])
        ? array_merge($_SESSION['cart'][$itemKey], ['quantity' => $_SESSION['cart'][$itemKey]['quantity'] + $quantity])
        : [
            'product_id' => $productId,
            'name' => $name,
            'price' => floatval($price),
            'quantity' => intval($quantity),
            'size' => $size,
            'image' => $image,
            'added_at' => time()
        ];
    return true;
}

function updateCartQuantity($itemKey, $quantity) {
    if (!isset($_SESSION['cart'][$itemKey])) return false;
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$itemKey]);
    } else {
        $_SESSION['cart'][$itemKey]['quantity'] = intval($quantity);
    }
    return true;
}

function removeFromCart($itemKey) {
    if (!isset($_SESSION['cart'][$itemKey])) return false;
    unset($_SESSION['cart'][$itemKey]);
    return true;
}

function getCart() {
    return $_SESSION['cart'];
}

function getCartCount() {
    return array_reduce($_SESSION['cart'], fn($sum, $item) => $sum + $item['quantity'], 0);
}

function getCartSubtotal() {
    return array_reduce($_SESSION['cart'], fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
}

function getCartTax() {
    return getCartSubtotal() * 0.08;
}

function getCartTotal() {
    return getCartSubtotal() + getCartTax();
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function isCartEmpty() {
    return empty($_SESSION['cart']);
}

function getCartSummary() {
    return [
        'items' => getCart(),
        'item_count' => getCartCount(),
        'subtotal' => getCartSubtotal(),
        'tax' => getCartTax(),
        'total' => getCartTotal()
    ];
}


function loginUser($userId, $email, $firstName, $lastName) {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'is_logged_in' => true,
        'id' => $userId,
        'email' => $email,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'full_name' => "$firstName $lastName",
        'login_time' => time()
    ];
    return true;
}

function logoutUser() {
    $_SESSION['user'] = [
        'is_logged_in' => false,
        'id' => null,
        'email' => null,
        'first_name' => null,
        'last_name' => null,
        'full_name' => 'Guest'
    ];
    session_regenerate_id(true);
    return true;
}

function isLoggedIn() {
    return $_SESSION['user']['is_logged_in'] ?? false;
}

function getUser() {
    return $_SESSION['user'];
}

function getUserId() {
    return $_SESSION['user']['id'] ?? null;
}

function getUserEmail() {
    return $_SESSION['user']['email'] ?? null;
}

function getUserFullName() {
    return $_SESSION['user']['full_name'] ?? 'Guest';
}

function getUserFirstName() {
    return $_SESSION['user']['first_name'] ?? 'Guest';
}

function requireAuth($redirectTo = '/Sessions_Inclusions/public/index.php') {
    if (!isLoggedIn()) {
        header("Location: $redirectTo");
        exit;
    }
}

function updateUser($data) {
    $_SESSION['user'] = array_merge($_SESSION['user'], array_intersect_key($data, $_SESSION['user']));
}
