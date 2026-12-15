<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
$me = db_row('SELECT * FROM users WHERE id = ?', [$uid]);
$today = date('Y-m-d');
$total    = (int)db_val('SELECT COUNT(*) FROM appointment WHERE userId = ?', [$uid]);
$upcoming = db_all("SELECT a.*, d.doctorName FROM appointment a JOIN doctors d ON d.id = a.doctorId
                    WHERE a.userId = ? AND a.userStatus = 1 AND a.doctorStatus = 1 AND a.appointmentDate >= ?
                    ORDER BY a.appointmentDate, STR_TO_DATE(a.appointmentTime, '%l:%i %p') LIMIT 4", [$uid, $today]);
$cancelled = (int)db_val('SELECT COUNT(*) FROM appointment WHERE userId = ? AND (userStatus = 0 OR doctorStatus = 0)', [$uid]);
$records   = (int)db_val('SELECT COUNT(*) FROM tblmedicalhistory h JOIN tblpatient p ON p.ID = h.PatientID WHERE p.PatientEmail = ?', [$me['email']]);
$first = explode(' ', trim($me['fullName']))[0];
page_start(['role' => 'patient', 'title' => 'Overview', 'nav' => 'dashboard', 'heading' => 'Hello, ' . $first, 'sub' => 'Here is what is coming up and what is on your record.']);
?>
<div class="banner">
  <svg class="ecg-line" viewBox="0 0 400 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 80H90l12-14 14 40 16-70 16 44h40l10-10 10 10h60l12-24 14 50 14-26h92"/></svg>
  <div><h2><?= $upcoming ? 'Your next visit is ' . e(fmt_date($upcoming[0]['appointmentDate'], 'D, d M')) . ' at ' . e($upcoming[0]['appointmentTime']) : 'No visits booked yet' ?></h2>
  <p><?= $upcoming ? 'With Dr. ' . e($upcoming[0]['doctorName']) . '.' : 'Pick a specialist and a time that suits you.' ?></p></div>
  <a class="btn" href="<?= e(url('hrms/book-appointment.php')) ?>"><?= icon('plus', 16) ?>Book appointment</a>
</div>

<div class="grid g3" style="margin-bottom:18px">
  <?= stat_tile('Appointments booked', $total, 'calendar', 'teal', 'hrms/appointment-history.php') ?>
  <?= stat_tile('Upcoming', count($upcoming), 'clock', 'blue', 'hrms/appointment-history.php') ?>
  <?= stat_tile('Vitals on record', $records, 'activity', 'amber', 'hrms/manage-medhistory.php', $cancelled ? $cancelled . ' appointment' . ($cancelled > 1 ? 's' : '') . ' cancelled' : '') ?>
</div>

<div class="grid g-main">
  <section class="card">
    <div class="card-head"><h2>Upcoming appointments</h2><a class="btn sm ghost" href="<?= e(url('hrms/appointment-history.php')) ?>">See all</a></div>
    <?php if (!$upcoming): echo empty_state('Nothing scheduled', 'When you book a visit it will show up here.', '<a class="btn" href="' . e(url('hrms/book-appointment.php')) . '">Book appointment</a>', 'calendar'); else: ?>
    <ul class="list">
      <?php foreach ($upcoming as $a): $t = strtotime($a['appointmentDate']); ?>
      <li><span class="when"><?= date('d', $t) ?><small><?= date('M', $t) ?></small></span>
        <div class="grow"><b>Dr. <?= e($a['doctorName']) ?></b><div class="muted small"><?= e($a['doctorSpecialization']) ?> · <?= e($a['appointmentTime']) ?></div></div>
        <span class="muted small"><?= e(money($a['consultancyFees'])) ?></span></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>
  <section class="card">
    <div class="card-head"><h2>Your details</h2><a class="btn sm ghost" href="<?= e(url('hrms/edit-profile.php')) ?>"><?= icon('edit', 15) ?>Edit</a></div>
    <dl class="dl" style="grid-template-columns:100px 1fr">
      <dt>Name</dt><dd><?= e($me['fullName']) ?></dd>
      <dt>Email</dt><dd><?= e($me['email']) ?></dd>
      <dt>City</dt><dd><?= e($me['city']) ?></dd>
      <dt>Member since</dt><dd><?= e(fmt_date($me['regDate'])) ?></dd>
    </dl>
  </section>
</div>
<?php page_end();
