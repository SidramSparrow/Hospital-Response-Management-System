<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$from = get('from'); $to = get('to');
$ok = preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to);
if ($ok && $from > $to) { flash('err', 'The start date must be before the end date.'); $ok = false; }
$pts = $appts = [];
if ($ok) {
    $pts = db_all('SELECT * FROM tblpatient WHERE DATE(CreationDate) BETWEEN ? AND ? ORDER BY CreationDate', [$from, $to]);
    $appts = db_all(APPT_SQL . ' WHERE a.appointmentDate BETWEEN ? AND ? ORDER BY a.appointmentDate, a.id', [$from, $to]);
}
page_start(['role' => 'admin', 'title' => 'Reports', 'nav' => 'reports', 'sub' => 'Patients added and appointments held between two dates.',
  'actions' => $ok ? '<button class="btn ghost" type="button" data-print>' . icon('print', 16) . 'Print</button>' : '']);
?>
<div class="card" style="margin-bottom:18px"><form method="get" class="form cols" style="align-items:end">
  <div class="field"><label for="f">From</label><input id="f" name="from" type="date" required value="<?= e($from ?: date('Y-m-01')) ?>"></div>
  <div class="field"><label for="t">To</label><input id="t" name="to" type="date" required value="<?= e($to ?: date('Y-m-d')) ?>"></div>
  <div class="full"><button class="btn" type="submit"><?= icon('chart', 16) ?>Run report</button></div></form></div>
<?php if ($ok): ?>
<div class="grid g2" style="margin-bottom:18px">
  <?= stat_tile('Patients added', count($pts), 'clipboard', 'teal', '', fmt_date($from) . ' to ' . fmt_date($to)) ?>
  <?= stat_tile('Appointments', count($appts), 'calendar', 'blue', '', fmt_date($from) . ' to ' . fmt_date($to)) ?></div>
<section class="card flush" style="margin-bottom:18px"><div class="card-head"><h2>Patients added</h2></div>
  <?= $pts ? patients_table($pts, 'rp') : empty_state('No patients added in this period', '', '', 'clipboard') ?></section>
<section class="card flush"><div class="card-head"><h2>Appointments</h2></div>
  <?= $appts ? appt_table($appts, 'ra') : empty_state('No appointments in this period', '', '', 'calendar') ?></section>
<?php endif; page_end();
