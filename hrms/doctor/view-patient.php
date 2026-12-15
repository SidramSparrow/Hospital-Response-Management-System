<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
$id = (int)get('viewid');
$p = db_row('SELECT * FROM tblpatient WHERE ID=? AND Docid=?', [$id, $did]);
if (!$p) { flash('err', 'Patient not found.'); redirect('hrms/doctor/manage-patient.php'); }
if (is_post()) {
    if (post('bp') === '' && post('bs') === '' && post('weight') === '' && post('temp') === '' && post('pres') === '') {
        flash('err', 'Enter at least one reading or a prescription.');
    } else {
        db_exec('INSERT INTO tblmedicalhistory (PatientID,BloodPressure,BloodSugar,Weight,Temperature,MedicalPres) VALUES (?,?,?,?,?,?)',
            [$id, post('bp'), post('bs'), post('weight'), post('temp'), post('pres')]);
        flash('ok', 'Medical record added.');
    }
    redirect('hrms/doctor/view-patient.php?viewid=' . $id);
}
$hist = db_all('SELECT * FROM tblmedicalhistory WHERE PatientID=? ORDER BY ID DESC', [$id]);
page_start(['role' => 'doctor', 'title' => 'Patient', 'nav' => 'patients', 'heading' => $p['PatientName'], 'sub' => 'Details and medical history.', 'back' => 'hrms/doctor/manage-patient.php',
  'actions' => '<a class="btn ghost" href="' . e(url('hrms/doctor/edit-patient.php?editid=' . $id)) . '">' . icon('edit', 16) . 'Edit details</a>']);
?>
<div class="grid g-main">
  <div class="stack">
    <section class="card"><div class="card-head"><h2>Add a record</h2></div>
      <form method="post" class="form cols"><?= csrf_field() ?>
        <div class="field"><label for="bp">Blood pressure</label><input id="bp" name="bp" type="text" placeholder="120/80"></div>
        <div class="field"><label for="bs">Blood sugar</label><input id="bs" name="bs" type="text" placeholder="90 mg/dL"></div>
        <div class="field"><label for="wt">Weight</label><input id="wt" name="weight" type="text" placeholder="68 kg"></div>
        <div class="field"><label for="tp">Temperature</label><input id="tp" name="temp" type="text" placeholder="98.6 °F"></div>
        <div class="field full"><label for="rx">Prescription</label><textarea id="rx" name="pres" rows="3"></textarea></div>
        <div class="full"><button class="btn" type="submit"><?= icon('plus', 16) ?>Save record</button></div>
      </form></section>
    <section class="card"><div class="card-head"><h2>History</h2></div>
      <?php if (!$hist): echo empty_state('No records yet', 'Saved readings and prescriptions appear here.', '', 'file'); else: ?>
      <ul class="timeline">
        <?php foreach ($hist as $h): ?>
        <li><time><?= e(fmt_datetime($h['CreationDate'])) ?></time>
          <div class="vitals" style="margin-top:8px">
            <div class="vital"><small>Blood pressure</small><b><?= e($h['BloodPressure'] ?: '—') ?></b></div>
            <div class="vital"><small>Blood sugar</small><b><?= e($h['BloodSugar'] ?: '—') ?></b></div>
            <div class="vital"><small>Weight</small><b><?= e($h['Weight'] ?: '—') ?></b></div>
            <div class="vital"><small>Temperature</small><b><?= e($h['Temperature'] ?: '—') ?></b></div>
          </div>
          <?php if ($h['MedicalPres']): ?><div class="rx"><?= e($h['MedicalPres']) ?></div><?php endif; ?></li>
        <?php endforeach; ?>
      </ul><?php endif; ?></section>
  </div>
  <section class="card"><div class="card-head"><h2>Details</h2></div>
    <dl class="dl" style="grid-template-columns:100px 1fr">
      <dt>Name</dt><dd><?= e($p['PatientName']) ?></dd><dt>Email</dt><dd><?= e($p['PatientEmail']) ?></dd>
      <dt>Contact</dt><dd><?= e($p['PatientContno']) ?></dd><dt>Gender</dt><dd><?= e($p['PatientGender']) ?></dd>
      <dt>Age</dt><dd><?= e($p['PatientAge']) ?></dd><dt>Address</dt><dd><?= e($p['PatientAdd']) ?></dd>
      <dt>Added</dt><dd><?= e(fmt_date($p['CreationDate'])) ?></dd>
      <dt>Notes</dt><dd><?= e($p['PatientMedhis'] ?: '—') ?></dd>
    </dl></section>
</div>
<?php page_end();
