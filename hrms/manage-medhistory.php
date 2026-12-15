<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
$rows = db_all('SELECT p.*, d.doctorName FROM tblpatient p JOIN users u ON u.email = p.PatientEmail LEFT JOIN doctors d ON d.id = p.Docid WHERE u.id = ? ORDER BY p.ID DESC', [$uid]);
page_start(['role' => 'patient', 'title' => 'Medical records', 'nav' => 'records', 'sub' => 'Records your doctors have created under your email address.']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No records yet', 'After a doctor adds you as a patient, your record and vitals will appear here.', '', 'file'); else: ?>
  <div class="table-wrap"><table class="t">
    <thead><tr><th>Patient</th><th>Doctor</th><th>Age</th><th>Added</th><th data-noexport></th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><div class="who-cell"><?= avatar($r['PatientName']) ?><div><b><?= e($r['PatientName']) ?></b><small><?= e($r['PatientContno']) ?></small></div></div></td>
      <td><?= $r['doctorName'] ? 'Dr. ' . e($r['doctorName']) : '—' ?></td><td><?= e($r['PatientAge']) ?></td><td><?= e(fmt_date($r['CreationDate'])) ?></td>
      <td><div class="acts"><a class="btn sm ghost" href="<?= e(url('hrms/view-medhistory.php?viewid=' . (int)$r['ID'])) ?>"><?= icon('eye', 15) ?>Open</a></div></td></tr>
    <?php endforeach; ?></tbody></table></div>
<?php endif; ?></div>
<?php page_end();
