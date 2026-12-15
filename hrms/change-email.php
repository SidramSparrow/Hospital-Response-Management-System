<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
if (is_post()) {
    $new = post('email');
    $row = db_row('SELECT password FROM users WHERE id = ?', [$uid]);
    if (!valid_email($new)) flash('err', 'Enter a valid email address.');
    elseif (!$row || !password_ok((string)($_POST['password'] ?? ''), (string)$row['password'])) flash('err', 'Your password is not correct.');
    elseif (db_val('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?', [$new, $uid])) flash('err', 'That email is already used by another account.');
    else { db_exec('UPDATE users SET email=?, updationDate=NOW() WHERE id=?', [$new, $uid]); $_SESSION['auth']['patient']['email'] = $new; flash('ok', 'Email updated.'); }
    redirect('hrms/change-email.php');
}
page_start(['role' => 'patient', 'title' => 'Change email', 'nav' => 'email', 'sub' => 'Your email is also how doctors link records to you.']);
?>
<div class="card narrow"><form method="post" class="form"><?= csrf_field() ?>
  <div class="field"><label>Current email</label><input type="email" value="<?= e(auth_email('patient')) ?>" readonly></div>
  <div class="field"><label for="e">New email</label><input id="e" name="email" type="email" required></div>
  <div class="field"><label for="p">Confirm with your password</label><input id="p" name="password" type="password" required autocomplete="current-password"></div>
  <div><button class="btn" type="submit"><?= icon('mail', 16) ?>Update email</button></div></form></div>
<?php page_end();
