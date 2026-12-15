<?php
/** Shared add/edit patient form. Expects $p (array) and $submit (label). */
?>
<form method="post" class="form cols">
  <?= csrf_field() ?>
  <div class="field"><label for="pn">Patient name</label><input id="pn" name="patname" type="text" required value="<?= e($p['PatientName']) ?>"></div>
  <div class="field"><label for="pc">Contact number</label><input id="pc" name="patcontact" type="tel" required pattern="[0-9]{7,12}" title="7 to 12 digits" value="<?= e($p['PatientContno']) ?>"></div>
  <div class="field full"><label for="pe">Email</label>
    <input id="pe" name="patemail" type="email" required value="<?= e($p['PatientEmail']) ?>"<?= !empty($check_email) ? ' data-avail="' . e(url('hrms/doctor/check_availability.php')) . '" data-avail-target="#pe-status"' : '' ?>>
    <span id="pe-status" class="status-msg" aria-live="polite"></span></div>
  <div class="field full"><span class="label">Gender</span>
    <div class="choice"><?php foreach (['Female', 'Male', 'Other'] as $g): ?>
      <label><input type="radio" name="gender" value="<?= $g ?>" required <?= strcasecmp((string)$p['PatientGender'], $g) === 0 ? 'checked' : '' ?>><?= $g ?></label>
    <?php endforeach; ?></div></div>
  <div class="field"><label for="pa">Age</label><input id="pa" name="patage" type="number" min="0" max="130" required value="<?= e($p['PatientAge']) ?>"></div>
  <div class="field"><label for="pd">Address</label><input id="pd" name="pataddress" type="text" required value="<?= e($p['PatientAdd']) ?>"></div>
  <div class="field full"><label for="pm">Medical history</label><textarea id="pm" name="medhis" rows="4"><?= e($p['PatientMedhis']) ?></textarea></div>
  <div class="full form-actions"><button class="btn" type="submit"><?= icon('check', 16) ?><?= e($submit) ?></button></div>
</form>
