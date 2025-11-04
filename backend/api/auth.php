<?php

if (!defined('BASE_PATH')) {
  define('BASE_PATH', dirname(__DIR__, 2));
}

require_once BASE_PATH . '/backend/helpers/sessions.php';
require_once BASE_PATH . '/backend/helpers/helpers.php';

header('Content-Type: application/json');

// Backward-compatible router: forward legacy requests to the new endpoint files.
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
  respondError('Method not allowed', 405);
}

$input = getJsonInput();

// Support application/json or form-encoded POSTs that include an `action` field.
$action = null;
if (isset($input['action'])) {
  $action = strtolower(trim($input['action']));
} elseif (isset($_POST['action'])) {
  $action = strtolower(trim($_POST['action']));
}

if (!$action) {
  respondError('Action is required (login, register, or logout)');
}

switch ($action) {
  case 'login':
    require __DIR__ . '/login.php';
    break;
  case 'register':
    require __DIR__ . '/register.php';
    break;
  case 'logout':
    require __DIR__ . '/logout.php';
    break;
  default:
    respondError('Invalid action. Use: login, register, or logout');
}
