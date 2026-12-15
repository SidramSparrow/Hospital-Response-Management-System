<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
if (is_post() && post('delete') !== '') {
    $id = (int)post('delete');
    if (db_val('SELECT COUNT(*) FROM appointment WHERE doctorId = ?', [$id])) flash('err', 'This doctor has appointments on record and cannot be deleted.');
    else flash(db_exec('DELETE FROM doctors WHERE id = ?', [$id]) ? 'ok' : 'err', 'Doctor deleted.');
    redirect('hrms/admin/manage-doctors.php');
}
$rows = db_all('SELECT * FROM doctors ORDER BY doctorName');
page_start(['role' => 'admin', 'title' => 'Doctors', 'nav' => 'doctors', 'sub' => 'Everyone who can sign in to the doctor portal.',
  'actions' => '<a class="btn" href="' . e(url('hrms/admin/add-doctor.php')) . '">' . icon('plus', 16) . 'Add doctor</a>']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No doctors yet', 'Add the first doctor so patients can book.', '<a class="btn" href="' . e(url('hrms/admin/add-doctor.php')) . '">Add doctor</a>', 'stethoscope'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> doctor<?= count($rows) > 1 ? 's' : '' ?></h2></div>
  <?= table_tools('docs', 'Filter by name, specialization or email') ?>
  <div class="table-wrap"><table class="t" id="docs"><thead><tr><th>Doctor</th><th>Specialization</th><th>Contact</th><th class="num">Fee</th><th>Added</th><th data-noexport></th></tr></thead><tbody>
  <?php foreach ($rows as $d): ?>
    <tr><td><div class="who-cell"><?= avatar($d['doctorName']) ?><div><b>Dr. <?= e($d['doctorName']) ?></b><small><?= e($d['docEmail']) ?></small></div></div></td>
    <td><?= e($d['specilization']) ?></td><td><?= e($d['contactno']) ?></td><td class="num"><?= e(money($d['docFees'])) ?></td><td class="nowrap"><?= e(fmt_date($d['creationDate'])) ?></td>
    <td><div class="acts"><a class="btn sm ghost" href="<?= e(url('hrms/admin/edit-doctor.php?id=' . (int)$d['id'])) ?>"><?= icon('edit', 15) ?>Edit</a>
      <?= action_form(url('hrms/admin/manage-doctors.php'), ['delete' => $d['id']], 'Delete', 'btn sm danger', 'Delete Dr. ' . $d['doctorName'] . '?') ?></div></td></tr>
  <?php endforeach; ?></tbody></table></div>
<?php endif; ?>
</div>
<?php page_end();
