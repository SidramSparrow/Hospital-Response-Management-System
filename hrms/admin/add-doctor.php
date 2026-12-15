<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$specs = db_all('SELECT specilization FROM doctorspecilization ORDER BY specilization');
$d = ['specilization' => '', 'doctorName' => '', 'address' => '', 'docFees' => '', 'contactno' => '', 'docEmail' => ''];
if (is_post()) {
    [$d, $err] = doctor_input(true);
    if (!$err && db_val('SELECT COUNT(*) FROM doctors WHERE docEmail = ?', [$d['docEmail']])) $err = 'A doctor with that email already exists.';
    if ($err) flash('err', $err);
    else {
        db_exec('INSERT INTO doctors (specilization,doctorName,address,docFees,contactno,docEmail,password) VALUES (?,?,?,?,?,?,?)',
            [$d['specilization'], $d['doctorName'], $d['address'], $d['docFees'], (int)$d['contactno'], $d['docEmail'], password_make((string)$_POST['password'])]);
        flash('ok', 'Dr. ' . $d['doctorName'] . ' was added.');
        redirect('hrms/admin/manage-doctors.php');
    }
}
page_start(['role' => 'admin', 'title' => 'Add doctor', 'nav' => 'adddoctor', 'back' => 'hrms/admin/manage-doctors.php', 'sub' => 'The doctor signs in with this email and password.']);
echo '<div class="card mid">'; doctor_form($d, $specs, true); echo '</div>';
page_end();
