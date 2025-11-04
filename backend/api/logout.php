<?php

define('BASE_PATH', dirname(__DIR__, 2));

require_once BASE_PATH . '/backend/helpers/sessions.php';
require_once BASE_PATH . '/backend/helpers/helpers.php';

header('Content-Type: application/json');

$_SERVER['REQUEST_METHOD'] === 'POST' 
    ?: respondError('Method not allowed', 405);

try {
    logoutUser();
    jsonResponse(['success' => true, 'message' => 'Logout successful']);
} catch (Exception $e) {
    respondError('Logout failed: ' . $e->getMessage(), 500);
}
