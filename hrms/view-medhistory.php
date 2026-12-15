<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
$vid = (int)get('viewid');
$p = db_row('SELECT p.* FROM tblpatient p JOIN users u ON u.email = p.PatientEmail WHERE p.ID = ? AND u.id = ?', [$vid, $uid]);
if (!$p) { flash('err', 'That record was not found.'); redirect('hrms/manage-medhistory.php'); }
$hist = db_all('SELECT * FROM tblmedicalhistory WHERE PatientID = ? ORDER BY ID DESC', [$vid]);
page_start(['role' => 'patient', 'title' => 'Medical record', 'nav' => 'records', 'heading' => $p['PatientName'], 'back' => 'hrms/manage-medhistory.php', 'sub' => 'Read-only view of your record.']);
?>
<div class="grid g-main">
<section class="card"><div class="card-head"><h2>History</h2></div>
<?php if (!$hist): echo empty_state('No vitals recorded', 'Your doctor will add readings after your visits.', '', 'activity'); else: ?>
<ul class="timeline"><?php foreach ($hist as $h): ?><li><time><?= e(fmt_datetime($h['CreationDate'])) ?></time>
  <div class="vitals" style="margin-top:8px">
    <div class="vital"><small>Blood pressure</small><b><?= e($h['BloodPressure'] ?: '—') ?></b></div>
    <div class="vital"><small>Blood sugar</small><b><?= e($h['BloodSugar'] ?: '—') ?></b></div>
    <div class="vital"><small>Weight</small><b><?= e($h['Weight'] ?: '—') ?></b></div>
    <div class="vital"><small>Temperature</small><b><?= e($h['Temperature'] ?: '—') ?></b></div></div>
  <?php if ($h['MedicalPres']): ?><div class="rx"><?= e($h['MedicalPres']) ?></div><?php endif; ?></li><?php endforeach; ?></ul>
<?php endif; ?></section>
<aside class="card"><div class="card-head"><h2>Details</h2></div>
<dl class="dl" style="grid-template-columns:110px 1fr"><dt>Name</dt><dd><?= e($p['PatientName']) ?></dd><dt>Contact</dt><dd><?= e($p['PatientContno']) ?></dd><dt>Email</dt><dd><?= e($p['PatientEmail']) ?></dd>
<dt>Gender</dt><dd><?= e(ucfirst((string)$p['PatientGender'])) ?></dd><dt>Age</dt><dd><?= e($p['PatientAge']) ?></dd><dt>Address</dt><dd><?= e($p['PatientAdd']) ?></dd><dt>History</dt><dd><?= e($p['PatientMedhis'] ?: '—') ?></dd></dl></aside>
</div>
<?php page_end();
