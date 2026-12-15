<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
$rows = db_all('SELECT * FROM tblpatient WHERE Docid=? ORDER BY ID DESC', [$did]);
page_start(['role' => 'doctor', 'title' => 'My patients', 'nav' => 'patients', 'sub' => 'Patients you have added.',
  'actions' => '<a class="btn" href="' . e(url('hrms/doctor/add-patient.php')) . '">' . icon('plus', 16) . 'Add patient</a>']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No patients yet', 'Add a patient to start recording their history.', '<a class="btn" href="' . e(url('hrms/doctor/add-patient.php')) . '">Add patient</a>', 'users'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> patient<?= count($rows) > 1 ? 's' : '' ?></h2></div>
  <?= table_tools('pats', 'Filter by name, phone or email') ?>
  <div class="table-wrap"><table class="t" id="pats">
    <thead><tr><th>Patient</th><th>Contact</th><th>Gender</th><th class="num">Age</th><th>Added</th><th data-noexport></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><div class="who-cell"><?= avatar($r['PatientName']) ?><div><b><?= e($r['PatientName']) ?></b><small><?= e($r['PatientEmail']) ?></small></div></div></td>
        <td><?= e($r['PatientContno']) ?></td><td><?= e($r['PatientGender']) ?></td><td class="num"><?= e($r['PatientAge']) ?></td>
        <td class="nowrap"><?= e(fmt_date($r['CreationDate'])) ?></td>
        <td><div class="acts">
          <a class="btn sm ghost" href="<?= e(url('hrms/doctor/view-patient.php?viewid=' . (int)$r['ID'])) ?>"><?= icon('eye', 15) ?>View</a>
          <a class="btn sm ghost" href="<?= e(url('hrms/doctor/edit-patient.php?editid=' . (int)$r['ID'])) ?>"><?= icon('edit', 15) ?>Edit</a>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
<?php endif; ?>
</div>
<?php page_end();
