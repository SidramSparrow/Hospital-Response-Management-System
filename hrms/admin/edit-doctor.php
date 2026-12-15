<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$id = (int)get('id');
$d = db_row('SELECT * FROM doctors WHERE id = ?', [$id]);
if (!$d) { flash('err', 'Doctor not found.'); redirect('hrms/admin/manage-doctors.php'); }
$specs = db_all('SELECT specilization FROM doctorspecilization ORDER BY specilization');
if (is_post()) {
    [$in, $err] = doctor_input(false);
    if (!$err && db_val('SELECT COUNT(*) FROM doctors WHERE docEmail = ? AND id <> ?', [$in['docEmail'], $id])) $err = 'Another doctor already uses that email.';
    if ($err) { flash('err', $err); $d = array_merge($d, $in); }
    else {
        db_exec('UPDATE doctors SET specilization=?,doctorName=?,address=?,docFees=?,contactno=?,docEmail=? WHERE id=?',
            [$in['specilization'], $in['doctorName'], $in['address'], $in['docFees'], (int)$in['contactno'], $in['docEmail'], $id]);
        flash('ok', 'Doctor details saved.');
        redirect('hrms/admin/manage-doctors.php');
    }
}
page_start(['role' => 'admin', 'title' => 'Edit doctor', 'nav' => 'doctors', 'back' => 'hrms/admin/manage-doctors.php', 'heading' => 'Edit Dr. ' . $d['doctorName']]);
echo '<div class="card mid">'; doctor_form($d, $specs, false); echo '</div>';
page_end();
