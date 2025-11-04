<?php

define('BASE_PATH', dirname(__DIR__, 2));

require_once BASE_PATH . '/backend/helpers/sessions.php';
require_once BASE_PATH . '/backend/helpers/helpers.php';
require_once BASE_PATH . '/backend/db.php';
require_once BASE_PATH . '/backend/models/User.php';
require_once BASE_PATH . '/backend/models/Cart.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondError('Method not allowed', 405);
}

$input = getJsonInput();

// Validate required fields
$required = ['email', 'password', 'first_name', 'last_name', 'phone', 'address'];
foreach ($required as $field) {
    if (!isset($input[$field]) || trim($input[$field]) === '') {
        respondError(ucfirst(str_replace('_', ' ', $field)) . ' is required');
    }
}

// Clean and validate input
$email = filter_var(trim($input['email']), FILTER_VALIDATE_EMAIL);
if (!$email) {
    respondError('Invalid email format');
}

$password = $input['password'];
if (strlen($password) < 6) {
    respondError('Password must be at least 6 characters long');
}

$userData = [
    'email' => $email,
    'password' => $password,
    'first_name' => trim($input['first_name']),
    'last_name' => trim($input['last_name']),
    'phone' => trim($input['phone']),
    'address' => trim($input['address'])
];

try {
    $pdo = require BASE_PATH . '/backend/db.php';
    
    if (User::emailExists($pdo, $email)) {
        respondError('Email already registered', 409);
    }
    
    $userId = User::create($pdo, $userData);
    if (!$userId) {
        respondError('Failed to create user account');
    }

    loginUser(
        $userId,
        $userData['email'],
        $userData['first_name'],
        $userData['last_name']
    );
    
    $cartId = Cart::getActiveCart($pdo, $userId);

    jsonResponse([
        'success' => true,
        'message' => 'Registration successful',
        'user' => [
            'id' => $userId,
            'email' => $userData['email'],
            'first_name' => $userData['first_name'],
            'last_name' => $userData['last_name'],
            'full_name' => "{$userData['first_name']} {$userData['last_name']}"
        ],
        'cart_count' => Cart::getItemCount($pdo, $cartId)
    ], 201);

} catch (Exception $e) {
    respondError('Registration failed: ' . $e->getMessage(), 500);
}
