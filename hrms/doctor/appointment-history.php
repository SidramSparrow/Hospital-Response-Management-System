<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
if (is_post() && post('cancel') !== '') {
    $n = db_exec('UPDATE appointment SET doctorStatus=0 WHERE id=? AND doctorId=?', [(int)post('cancel'), $did]);
    flash($n ? 'ok' : 'err', $n ? 'Appointment cancelled.' : 'That appointment could not be cancelled.');
    redirect('hrms/doctor/appointment-history.php');
}
$rows = db_all('SELECT a.*, u.fullName FROM appointment a JOIN users u ON u.id=a.userId WHERE a.doctorId=? ORDER BY a.appointmentDate DESC, a.id DESC', [$did]);
page_start(['role' => 'doctor', 'title' => 'Appointments', 'nav' => 'history', 'sub' => 'Everyone who has booked with you, newest first.']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No appointments yet', 'Bookings from patients will show up here.', '', 'calendar'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> appointment<?= count($rows) > 1 ? 's' : '' ?></h2></div>
  <?= table_tools('appts', 'Filter by patient, date or status') ?>
  <div class="table-wrap"><table class="t" id="appts">
    <thead><tr><th>Patient</th><th>Specialization</th><th>Date and time</th><th class="num">Fee</th><th>Status</th><th data-noexport></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $a): [$label, $tone] = appt_status($a); ?>
      <tr>
        <td><div class="who-cell"><?= avatar($a['fullName']) ?><div><b><?= e($a['fullName']) ?></b></div></div></td>
        <td><?= e($a['doctorSpecialization']) ?></td>
        <td class="nowrap"><?= e(fmt_date($a['appointmentDate'])) ?><br><span class="muted small"><?= e($a['appointmentTime']) ?></span></td>
        <td class="num"><?= e(money($a['consultancyFees'])) ?></td>
        <td><?= badge($label, $tone) ?></td>
        <td><div class="acts"><?php if ($tone === 'ok') echo action_form(url('hrms/doctor/appointment-history.php'), ['cancel' => $a['id']], 'Cancel', 'btn sm danger', 'Cancel this appointment?', 'x'); ?></div></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
<?php endif; ?>
</div>
<?php page_end();
