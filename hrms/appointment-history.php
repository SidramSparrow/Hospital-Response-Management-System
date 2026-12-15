<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
if (is_post() && post('cancel') !== '') {
    $n = db_exec('UPDATE appointment SET userStatus = 0 WHERE id = ? AND userId = ?', [(int)post('cancel'), $uid]);
    flash($n ? 'ok' : 'err', $n ? 'Appointment cancelled.' : 'That appointment could not be cancelled.');
    redirect('hrms/appointment-history.php');
}
$rows = db_all('SELECT a.*, d.doctorName FROM appointment a JOIN doctors d ON d.id = a.doctorId WHERE a.userId = ? ORDER BY a.appointmentDate DESC, a.id DESC', [$uid]);
page_start(['role' => 'patient', 'title' => 'My appointments', 'nav' => 'history', 'sub' => 'Every visit you have booked, newest first.',
  'actions' => '<a class="btn" href="' . e(url('hrms/book-appointment.php')) . '">' . icon('plus', 16) . 'Book appointment</a>']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No appointments yet', 'Book your first visit with one of our doctors.', '<a class="btn" href="' . e(url('hrms/book-appointment.php')) . '">Book appointment</a>', 'calendar'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> appointment<?= count($rows) > 1 ? 's' : '' ?></h2></div>
  <?= table_tools('appts', 'Filter by doctor, date or status') ?>
  <div class="table-wrap"><table class="t" id="appts">
    <thead><tr><th>Doctor</th><th>Specialization</th><th>Date and time</th><th class="num">Fee</th><th>Status</th><th data-noexport></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $a): [$label, $tone] = appt_status($a); ?>
      <tr>
        <td><div class="who-cell"><?= avatar($a['doctorName']) ?><div><b>Dr. <?= e($a['doctorName']) ?></b></div></div></td>
        <td><?= e($a['doctorSpecialization']) ?></td>
        <td class="nowrap"><?= e(fmt_date($a['appointmentDate'])) ?><br><span class="muted small"><?= e($a['appointmentTime']) ?></span></td>
        <td class="num"><?= e(money($a['consultancyFees'])) ?></td>
        <td><?= badge($label, $tone) ?></td>
        <td><div class="acts"><?php if ($tone === 'ok') echo action_form(url('hrms/appointment-history.php'), ['cancel' => $a['id']], 'Cancel', 'btn sm danger', 'Cancel this appointment?', 'x'); ?></div></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
<?php endif; ?>
</div>
<?php page_end();
