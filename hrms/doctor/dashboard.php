<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
$today = date('Y-m-d');
$todayN = (int)db_val('SELECT COUNT(*) FROM appointment WHERE doctorId=? AND appointmentDate=? AND userStatus=1 AND doctorStatus=1', [$did, $today]);
$upcoming = db_all("SELECT a.*, u.fullName FROM appointment a JOIN users u ON u.id=a.userId
  WHERE a.doctorId=? AND a.userStatus=1 AND a.doctorStatus=1 AND a.appointmentDate>=?
  ORDER BY a.appointmentDate, STR_TO_DATE(a.appointmentTime,'%l:%i %p') LIMIT 6", [$did, $today]);
$upN = (int)db_val('SELECT COUNT(*) FROM appointment WHERE doctorId=? AND userStatus=1 AND doctorStatus=1 AND appointmentDate>=?', [$did, $today]);
$patients = (int)db_val('SELECT COUNT(*) FROM tblpatient WHERE Docid=?', [$did]);
$total = (int)db_val('SELECT COUNT(*) FROM appointment WHERE doctorId=?', [$did]);
page_start(['role' => 'doctor', 'title' => 'Overview', 'nav' => 'dashboard', 'heading' => 'Hello, Dr. ' . auth_name('doctor'), 'sub' => 'Your schedule and patients at a glance.']);
?>
<div class="grid g4" style="margin-bottom:18px">
  <?= stat_tile('Today', $todayN, 'clock', 'coral', 'hrms/doctor/appointment-history.php') ?>
  <?= stat_tile('Upcoming', $upN, 'calendar', 'blue', 'hrms/doctor/appointment-history.php') ?>
  <?= stat_tile('All appointments', $total, 'list', 'teal', 'hrms/doctor/appointment-history.php') ?>
  <?= stat_tile('My patients', $patients, 'users', 'amber', 'hrms/doctor/manage-patient.php') ?>
</div>
<section class="card">
  <div class="card-head"><h2>Upcoming appointments</h2><a class="btn sm ghost" href="<?= e(url('hrms/doctor/appointment-history.php')) ?>">See all</a></div>
  <?php if (!$upcoming): echo empty_state('Nothing scheduled', 'Confirmed appointments will appear here.', '', 'calendar'); else: ?>
  <ul class="list">
    <?php foreach ($upcoming as $a): $t = strtotime($a['appointmentDate']); ?>
    <li><span class="when"><?= date('d', $t) ?><small><?= date('M', $t) ?></small></span>
      <div class="grow"><b><?= e($a['fullName']) ?></b><div class="muted small"><?= e($a['appointmentTime']) ?> · <?= e($a['doctorSpecialization']) ?></div></div>
      <span class="muted small"><?= e(money($a['consultancyFees'])) ?></span></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</section>
<?php page_end();
