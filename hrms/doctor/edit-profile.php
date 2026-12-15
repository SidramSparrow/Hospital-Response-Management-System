<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
if (is_post()) {
    $fees = post('docfees'); $contact = preg_replace('/\D/', '', post('doccontact'));
    if (post('docname') === '' || post('Doctorspecialization') === '') flash('err', 'Enter your name and specialization.');
    elseif (!ctype_digit($fees)) flash('err', 'Fees must be a whole number.');
    elseif (strlen($contact) < 7 || strlen($contact) > 12) flash('err', 'Contact number should be 7 to 12 digits.');
    else {
        db_exec('UPDATE doctors SET specilization=?, doctorName=?, address=?, docFees=?, contactno=? WHERE id=?',
            [post('Doctorspecialization'), post('docname'), post('clinicaddress'), $fees, (int)$contact, $did]);
        $_SESSION['auth']['doctor']['name'] = post('docname');
        flash('ok', 'Profile updated.');
    }
    redirect('hrms/doctor/edit-profile.php');
}
$d = db_row('SELECT * FROM doctors WHERE id=?', [$did]);
$specs = db_all('SELECT DISTINCT specilization FROM doctorspecilization ORDER BY specilization');
page_start(['role' => 'doctor', 'title' => 'Profile', 'nav' => 'profile', 'sub' => 'Patients see this when they book with you.']);
?>
<div class="card mid">
  <form method="post" class="form cols"><?= csrf_field() ?>
    <div class="field"><label for="dn">Full name</label><input id="dn" name="docname" type="text" required value="<?= e($d['doctorName']) ?>"></div>
    <div class="field"><label for="ds">Specialization</label><select id="ds" name="Doctorspecialization" required>
      <?php foreach ($specs as $s): ?><option <?= $s['specilization'] === $d['specilization'] ? 'selected' : '' ?>><?= e($s['specilization']) ?></option><?php endforeach; ?></select></div>
    <div class="field full"><label for="da">Clinic address</label><textarea id="da" name="clinicaddress" rows="3"><?= e($d['address']) ?></textarea></div>
    <div class="field"><label for="df">Consultancy fees (₹)</label><input id="df" name="docfees" type="number" min="0" required value="<?= e($d['docFees']) ?>"></div>
    <div class="field"><label for="dc">Contact number</label><input id="dc" name="doccontact" type="tel" required value="<?= e($d['contactno']) ?>"></div>
    <div class="field full"><label for="de">Email</label><input id="de" type="email" value="<?= e($d['docEmail']) ?>" readonly><span class="hint">Your email is your sign-in and can only be changed by an administrator.</span></div>
    <div class="full form-actions"><button class="btn" type="submit"><?= icon('check', 16) ?>Save profile</button></div>
  </form>
</div>
<?php page_end();
