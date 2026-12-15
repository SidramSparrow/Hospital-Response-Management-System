<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$id = (int)get('id');
$s = db_row('SELECT * FROM doctorspecilization WHERE id = ?', [$id]);
if (!$s) { flash('err', 'Specialization not found.'); redirect('hrms/admin/specializations.php'); }
if (is_post()) {
    $n = post('specialization');
    if ($n === '') flash('err', 'Enter a name.');
    elseif (db_val('SELECT COUNT(*) FROM doctorspecilization WHERE LOWER(specilization)=LOWER(?) AND id<>?', [$n, $id])) flash('err', '"' . $n . '" already exists.');
    else {
        db_exec('UPDATE doctors SET specilization = ? WHERE specilization = ?', [$n, $s['specilization']]);
        db_exec('UPDATE doctorspecilization SET specilization = ? WHERE id = ?', [$n, $id]);
        flash('ok', 'Specialization renamed. Doctors were updated too.');
        redirect('hrms/admin/specializations.php');
    }
}
page_start(['role' => 'admin', 'title' => 'Edit specialization', 'nav' => 'spec', 'back' => 'hrms/admin/specializations.php']);
?>
<div class="card narrow"><form method="post" class="form"><?= csrf_field() ?>
  <div class="field"><label for="s">Name</label><input id="s" name="specialization" type="text" required value="<?= e($s['specilization']) ?>"></div>
  <div class="form-actions"><button class="btn" type="submit"><?= icon('check', 16) ?>Save changes</button><a class="btn ghost" href="<?= e(url('hrms/admin/specializations.php')) ?>">Cancel</a></div></form></div>
<?php page_end();
