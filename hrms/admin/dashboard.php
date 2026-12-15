<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$months = $labels = $vals = [];
for ($i = 5; $i >= 0; $i--) { $k = date('Y-m', strtotime("first day of -$i month")); $months[$k] = 0; $labels[] = date('M', strtotime($k . '-01')); }
foreach (db_all('SELECT DATE_FORMAT(postingDate, "%Y-%m") m, COUNT(*) c FROM appointment WHERE postingDate >= ? GROUP BY m', [date('Y-m-01', strtotime('-5 month'))]) as $r)
    if (isset($months[$r['m']])) $months[$r['m']] = (int)$r['c'];
$vals = array_values($months);
$bySpec = db_all('SELECT doctorSpecialization s, COUNT(*) c FROM appointment WHERE doctorSpecialization IS NOT NULL GROUP BY s ORDER BY c DESC LIMIT 6');
$recent = db_all(APPT_SQL . ' ORDER BY a.id DESC LIMIT 6');
$unread = (int)db_val('SELECT COUNT(*) FROM tblcontactus WHERE IsRead IS NULL');
page_start(['role' => 'admin', 'title' => 'Overview', 'nav' => 'dashboard', 'sub' => 'Hospital activity at a glance.']);
?>
<div class="grid g4" style="margin-bottom:18px">
  <?= stat_tile('Registered users', (int)db_val('SELECT COUNT(*) FROM users'), 'users', 'teal', 'hrms/admin/manage-users.php') ?>
  <?= stat_tile('Doctors', (int)db_val('SELECT COUNT(*) FROM doctors'), 'stethoscope', 'blue', 'hrms/admin/manage-doctors.php') ?>
  <?= stat_tile('Appointments', (int)db_val('SELECT COUNT(*) FROM appointment'), 'calendar', 'amber', 'hrms/admin/appointment-history.php') ?>
  <?= stat_tile('Patient records', (int)db_val('SELECT COUNT(*) FROM tblpatient'), 'clipboard', 'teal', 'hrms/admin/manage-patient.php') ?>
</div>
<?php if ($unread): ?>
<div class="notice warn"><?= icon('inbox', 18) ?><span><?= $unread ?> unread contact message<?= $unread > 1 ? 's' : '' ?> waiting. <a href="<?= e(url('hrms/admin/unread-queries.php')) ?>">Open the inbox</a></span></div>
<?php endif; ?>
<div class="grid g-main" style="margin-bottom:18px">
  <section class="card"><div class="card-head"><div><h2>Appointments per month</h2><p>Bookings made over the last six months</p></div></div><?= chart_bars($labels, $vals) ?></section>
  <section class="card"><div class="card-head"><div><h2>By specialization</h2><p>Most booked first</p></div></div>
    <?= $bySpec ? chart_rank($bySpec, 's', 'c') : empty_state('No bookings yet') ?></section>
</div>
<section class="card flush">
  <div class="card-head"><h2>Latest appointments</h2><a class="btn sm ghost" href="<?= e(url('hrms/admin/appointment-history.php')) ?>">See all</a></div>
  <?php if (!$recent): echo empty_state('No appointments yet', 'Bookings made by patients will appear here.', '', 'calendar'); else: ?>
  <div class="table-wrap"><table class="t"><thead><tr><th>Patient</th><th>Doctor</th><th>Date and time</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($recent as $a): [$l, $t] = appt_status($a); ?>
    <tr><td><div class="who-cell"><?= avatar($a['pname']) ?><b><?= e($a['pname']) ?></b></div></td><td>Dr. <?= e($a['docname']) ?></td>
    <td class="nowrap"><?= e(fmt_date($a['appointmentDate'])) ?> <span class="muted small"><?= e($a['appointmentTime']) ?></span></td><td><?= badge($l, $t) ?></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
<?php page_end();
