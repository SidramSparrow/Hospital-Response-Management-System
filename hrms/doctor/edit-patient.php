<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
$id = (int)get('editid');
$p = db_row('SELECT * FROM tblpatient WHERE ID=? AND Docid=?', [$id, $did]);
if (!$p) { flash('err', 'Patient not found.'); redirect('hrms/doctor/manage-patient.php'); }
if (is_post()) {
    $contact = preg_replace('/\D/', '', post('patcontact'));
    if (post('patname') === '' || !valid_email(post('patemail')) || !ctype_digit(post('patage')) || strlen($contact) < 7 || strlen($contact) > 12) {
        flash('err', 'Check the name, email, age and contact number.');
    } elseif (db_val('SELECT COUNT(*) FROM tblpatient WHERE PatientEmail=? AND ID<>?', [post('patemail'), $id])) {
        flash('err', 'Another patient already uses that email.');
    } else {
        db_exec('UPDATE tblpatient SET PatientName=?,PatientContno=?,PatientEmail=?,PatientGender=?,PatientAdd=?,PatientAge=?,PatientMedhis=? WHERE ID=? AND Docid=?',
            [post('patname'), (int)$contact, post('patemail'), post('gender'), post('pataddress'), (int)post('patage'), post('medhis'), $id, $did]);
        flash('ok', 'Patient details updated.');
        redirect('hrms/doctor/manage-patient.php');
    }
    redirect('hrms/doctor/edit-patient.php?editid=' . $id);
}
$submit = 'Save changes';
page_start(['role' => 'doctor', 'title' => 'Edit patient', 'nav' => 'patients', 'heading' => 'Edit ' . $p['PatientName'], 'back' => 'hrms/doctor/manage-patient.php']);
?>
<div class="card mid"><?php include __DIR__ . '/_patient_form.php'; ?></div>
<?php page_end();
