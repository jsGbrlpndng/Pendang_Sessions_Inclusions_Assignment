<?php
// Simple integration tests for auth endpoints.
// Run from command line: php backend/tests/integration_auth_tests.php

function postJson($url, $data) {
  $ch = curl_init($url);
  $payload = json_encode($data);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
  $resp = curl_exec($ch);
  $err = curl_error($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  return [$resp, $err, $code];
}

$base = 'http://localhost/Sessions_Inclusions/backend/api';

echo "Running auth integration tests against $base\n";

// Use a unique email per run
$random = time();
$email = "test+{$random}@example.com";
$password = 'secret123';

// 1) Register
list($resp, $err, $code) = postJson("$base/register.php", [
  'email' => $email,
  'password' => $password,
  'first_name' => 'Int',
  'last_name' => 'Test',
  'phone' => '+10000000000',
  'address' => '123 Test St'
]);

if ($err) {
  echo "Register request failed: $err\n";
  exit(2);
}

$json = json_decode($resp, true);
echo "Register response (HTTP $code): " . ($resp ?: '<no body>') . "\n";
if (!$json || empty($json['success'])) {
  echo "Register test failed.\n";
  exit(3);
}

// 2) Login
list($resp, $err, $code) = postJson("$base/login.php", [
  'email' => $email,
  'password' => $password
]);

if ($err) {
  echo "Login request failed: $err\n";
  exit(4);
}

$json = json_decode($resp, true);
echo "Login response (HTTP $code): " . ($resp ?: '<no body>') . "\n";
if (!$json || empty($json['success'])) {
  echo "Login test failed.\n";
  exit(5);
}

// 3) Logout
list($resp, $err, $code) = postJson("$base/logout.php", []);

if ($err) {
  echo "Logout request failed: $err\n";
  exit(6);
}

$json = json_decode($resp, true);
echo "Logout response (HTTP $code): " . ($resp ?: '<no body>') . "\n";
if (!$json || empty($json['success'])) {
  echo "Logout test failed.\n";
  exit(7);
}

echo "All auth integration tests passed.\n";
exit(0);
