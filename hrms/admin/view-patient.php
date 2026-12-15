<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$vid = (int)get('viewid');
$p = db_row('SELECT p.*, d.doctorName FROM tblpatient p LEFT JOIN doctors d ON d.id = p.Docid WHERE p.ID = ?', [$vid]);
if (!$p) { flash('err', 'Patient not found.'); redirect('hrms/admin/manage-patient.php'); }
if (is_post()) {
    $f = ['bp' => post('bp'), 'bs' => post('bs'), 'weight' => post('weight'), 'temp' => post('temp'), 'pres' => post('pres')];
    if ($f['bp'] === '' || $f['bs'] === '' || $f['pres'] === '') flash('err', 'Enter blood pressure, blood sugar and a prescription.');
    else {
        db_exec('INSERT INTO tblmedicalhistory (PatientID,BloodPressure,BloodSugar,Weight,Temperature,MedicalPres) VALUES (?,?,?,?,?,?)',
            [$vid, $f['bp'], $f['bs'], $f['weight'], $f['temp'], $f['pres']]);
        flash('ok', 'Medical history added.');
    }
    redirect('hrms/admin/view-patient.php?viewid=' . $vid);
}
$hist = db_all('SELECT * FROM tblmedicalhistory WHERE PatientID = ? ORDER BY CreationDate DESC, ID DESC', [$vid]);
page_start(['role' => 'admin', 'title' => 'Patient record', 'nav' => 'patients', 'back' => 'hrms/admin/manage-patient.php', 'heading' => $p['PatientName'], 'sub' => 'Added ' . fmt_date($p['CreationDate']) . ($p['doctorName'] ? ' by Dr. ' . $p['doctorName'] : '')]);
?>
<div class="grid g-main">
  <div class="stack">
    <section class="card"><div class="card-head"><h2>Details</h2></div>
      <dl class="dl"><dt>Email</dt><dd><?= e($p['PatientEmail']) ?></dd><dt>Contact</dt><dd><?= e($p['PatientContno']) ?></dd>
      <dt>Gender</dt><dd><?= e(ucfirst((string)$p['PatientGender'])) ?></dd><dt>Age</dt><dd><?= e($p['PatientAge']) ?></dd>
      <dt>Address</dt><dd><?= e($p['PatientAdd']) ?></dd><dt>Medical history</dt><dd><?= nl2br(e($p['PatientMedhis'])) ?></dd></dl></section>
    <section class="card"><div class="card-head"><h2>Visit history</h2></div>
      <?php if (!$hist): echo empty_state('No vitals recorded', 'Add the first set using the form.', '', 'activity'); else: ?>
      <ul class="timeline"><?php foreach ($hist as $h): ?><li><time><?= e(fmt_datetime($h['CreationDate'])) ?></time>
        <div class="vitals" style="margin-top:8px">
          <div class="vital"><small>Blood pressure</small><b><?= e($h['BloodPressure']) ?></b></div><div class="vital"><small>Blood sugar</small><b><?= e($h['BloodSugar']) ?></b></div>
          <div class="vital"><small>Weight</small><b><?= e($h['Weight']) ?></b></div><div class="vital"><small>Temperature</small><b><?= e($h['Temperature']) ?></b></div></div>
        <div class="rx"><?= e($h['MedicalPres']) ?></div></li><?php endforeach; ?></ul><?php endif; ?>
    </section>
  </div>
  <section class="card"><div class="card-head"><h2>Add vitals</h2></div>
    <form method="post" class="form"><?= csrf_field() ?>
      <div class="field"><label for="bp">Blood pressure</label><input id="bp" name="bp" type="text" required placeholder="120/80"></div>
      <div class="field"><label for="bs">Blood sugar</label><input id="bs" name="bs" type="text" required placeholder="90 mg/dL"></div>
      <div class="field"><label for="w">Weight</label><input id="w" name="weight" type="text" placeholder="70 kg"></div>
      <div class="field"><label for="t">Temperature</label><input id="t" name="temp" type="text" placeholder="98.6 F"></div>
      <div class="field"><label for="rx">Prescription</label><textarea id="rx" name="pres" rows="4" required></textarea></div>
      <button class="btn" type="submit"><?= icon('plus', 16) ?>Save vitals</button></form></section>
</div>
<?php page_end();
