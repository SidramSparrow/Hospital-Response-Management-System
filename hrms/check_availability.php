<?php
// Returns JSON about whether an email is free to register as a patient.
define('NO_CSRF', true);
require __DIR__ . '/../core/bootstrap.php';
header('Content-Type: application/json');
$email = post('email');
if (!valid_email($email)) { echo json_encode(['available' => false, 'message' => 'Enter a valid email address.']); exit; }
$taken = (int)db_val('SELECT COUNT(*) FROM users WHERE email = ?', [$email]) > 0;
echo json_encode(['available' => !$taken, 'message' => $taken ? 'That email is already registered.' : 'Email is available.']);
