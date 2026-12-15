<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
if (is_post()) {
    $g = post('gender');
    if (post('fname') === '' || post('address') === '' || post('city') === '' || !in_array($g, ['male', 'female', 'other'], true)) flash('err', 'Fill in every field.');
    else {
        db_exec('UPDATE users SET fullName=?, address=?, city=?, gender=?, updationDate=NOW() WHERE id=?', [post('fname'), post('address'), post('city'), $g, $uid]);
        $_SESSION['auth']['patient']['name'] = post('fname');
        flash('ok', 'Profile updated.');
    }
    redirect('hrms/edit-profile.php');
}
$u = db_row('SELECT * FROM users WHERE id = ?', [$uid]);
page_start(['role' => 'patient', 'title' => 'Profile', 'nav' => 'profile', 'sub' => 'Registered ' . fmt_date($u['regDate']) . '.']);
?>
<div class="card mid"><form method="post" class="form cols"><?= csrf_field() ?>
  <div class="field full"><label for="f">Full name</label><input id="f" name="fname" type="text" required value="<?= e($u['fullName']) ?>"></div>
  <div class="field"><label for="a">Address</label><input id="a" name="address" type="text" required value="<?= e($u['address']) ?>"></div>
  <div class="field"><label for="c">City</label><input id="c" name="city" type="text" required value="<?= e($u['city']) ?>"></div>
  <div class="field full"><span class="label">Gender</span><div class="choice"><?php foreach (['female' => 'Female', 'male' => 'Male', 'other' => 'Other'] as $k => $l): ?><label><input type="radio" name="gender" value="<?= $k ?>" <?= $u['gender'] === $k ? 'checked' : '' ?>><?= $l ?></label><?php endforeach; ?></div></div>
  <div class="field full"><label>Email</label><input type="email" value="<?= e($u['email']) ?>" readonly><span class="hint"><a href="<?= e(url('hrms/change-email.php')) ?>">Change your email</a></span></div>
  <div class="full"><button class="btn" type="submit"><?= icon('check', 16) ?>Save changes</button></div></form></div>
<?php page_end();
