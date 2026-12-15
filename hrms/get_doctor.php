<?php
// JSON for the booking form: doctors of a specialization, or the fee of one doctor.
require __DIR__ . '/../core/bootstrap.php';
require_login('patient');
header('Content-Type: application/json');
if (post('specialization') !== '') {
    echo json_encode(db_all('SELECT id, doctorName AS name, docFees AS fees FROM doctors WHERE specilization = ? ORDER BY doctorName', [post('specialization')]));
} elseif (post('doctor') !== '') {
    echo json_encode(['fees' => (int)db_val('SELECT docFees FROM doctors WHERE id = ?', [(int)post('doctor')])]);
} elseif (post('booked') !== '') {
    // Taken half-hour slots for a doctor on a date
    $rows = db_all('SELECT appointmentTime FROM appointment WHERE doctorId = ? AND appointmentDate = ? AND userStatus = 1 AND doctorStatus = 1', [(int)post('booked'), post('date')]);
    echo json_encode(array_column($rows, 'appointmentTime'));
} else echo '[]';
