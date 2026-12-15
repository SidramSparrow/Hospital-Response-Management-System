<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
$p = ['PatientName' => '', 'PatientContno' => '', 'PatientEmail' => '', 'PatientGender' => '', 'PatientAdd' => '', 'PatientAge' => '', 'PatientMedhis' => ''];
if (is_post()) {
    $p = ['PatientName' => post('patname'), 'PatientContno' => preg_replace('/\D/', '', post('patcontact')), 'PatientEmail' => post('patemail'),
          'PatientGender' => post('gender'), 'PatientAdd' => post('pataddress'), 'PatientAge' => post('patage'), 'PatientMedhis' => post('medhis')];
    if ($p['PatientName'] === '' || $p['PatientAdd'] === '') flash('err', 'Enter the patient name and address.');
    elseif (!valid_email($p['PatientEmail'])) flash('err', 'Enter a valid email address.');
    elseif (!ctype_digit($p['PatientAge']) || (int)$p['PatientAge'] > 130) flash('err', 'Enter a valid age.');
    elseif (strlen($p['PatientContno']) < 7 || strlen($p['PatientContno']) > 12) flash('err', 'Contact number should be 7 to 12 digits.');
    elseif (db_val('SELECT COUNT(*) FROM tblpatient WHERE PatientEmail=?', [$p['PatientEmail']])) flash('err', 'A patient with that email already exists.');
    else {
        db_exec('INSERT INTO tblpatient (Docid,PatientName,PatientContno,PatientEmail,PatientGender,PatientAdd,PatientAge,PatientMedhis) VALUES (?,?,?,?,?,?,?,?)',
            [$did, $p['PatientName'], (int)$p['PatientContno'], $p['PatientEmail'], $p['PatientGender'], $p['PatientAdd'], (int)$p['PatientAge'], $p['PatientMedhis']]);
        flash('ok', 'Patient added.');
        redirect('hrms/doctor/manage-patient.php');
    }
}
$check_email = true; $submit = 'Add patient';
page_start(['role' => 'doctor', 'title' => 'Add patient', 'nav' => 'add', 'sub' => 'Create a record you can add vitals and prescriptions to.']);
?>
<div class="card mid"><?php include __DIR__ . '/_patient_form.php'; ?></div>
<?php page_end();
