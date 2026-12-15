<?php
// JSON: is this email free for a new patient record?
define('NO_CSRF', true);
require __DIR__ . '/../../core/bootstrap.php';
require_login('doctor');
header('Content-Type: application/json');
$email = post('email');
if (!valid_email($email)) { echo json_encode(['available' => false, 'message' => 'Enter a valid email address.']); exit; }
$taken = (int)db_val('SELECT COUNT(*) FROM tblpatient WHERE PatientEmail = ?', [$email]) > 0;
echo json_encode(['available' => !$taken, 'message' => $taken ? 'A patient with that email already exists.' : 'Email is available.']);
