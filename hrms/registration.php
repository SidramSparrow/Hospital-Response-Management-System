<?php
require __DIR__ . '/../core/bootstrap.php';
redirect_if_logged_in('patient');
$err = '';
$v = ['full_name' => '', 'address' => '', 'city' => '', 'gender' => '', 'email' => ''];
if (is_post()) {
    foreach ($v as $k => $_) $v[$k] = post($k);
    $pw = (string)($_POST['password'] ?? '');
    if ($v['full_name'] === '' || $v['address'] === '' || $v['city'] === '') $err = 'Fill in your name, address and city.';
    elseif (!in_array($v['gender'], ['male', 'female', 'other'], true)) $err = 'Choose a gender option.';
    elseif (!valid_email($v['email'])) $err = 'Enter a valid email address.';
    elseif ($e = password_problem($pw)) $err = $e;
    elseif ($pw !== (string)($_POST['password_again'] ?? '')) $err = 'The two passwords do not match.';
    elseif (db_val('SELECT COUNT(*) FROM users WHERE email = ?', [$v['email']])) $err = 'An account with that email already exists. Try signing in.';
    else {
        db_exec('INSERT INTO users (fullName,address,city,gender,email,password) VALUES (?,?,?,?,?,?)',
            [$v['full_name'], $v['address'], $v['city'], $v['gender'], $v['email'], password_make($pw)]);
        flash('ok', 'Account created. Sign in to book your first appointment.');
        redirect('hrms/user-login.php');
    }
}
auth_start(['title' => 'Create account', 'heading' => 'Create your patient account', 'sub' => 'It takes about a minute. You can book straight away afterwards.', 'role' => 'patient', 'wide' => true]);
if ($err) echo '<div class="notice err">' . icon('alert', 18) . '<span>' . e($err) . '</span></div>';
?>
  <form method="post" class="form cols" data-match="password,password_again">
    <?= csrf_field() ?>
    <div class="field full"><label for="fn">Full name</label><input id="fn" name="full_name" type="text" required autocomplete="name" value="<?= e($v['full_name']) ?>"></div>
    <div class="field"><label for="ad">Address</label><input id="ad" name="address" type="text" required autocomplete="street-address" value="<?= e($v['address']) ?>"></div>
    <div class="field"><label for="ci">City</label><input id="ci" name="city" type="text" required autocomplete="address-level2" value="<?= e($v['city']) ?>"></div>
    <div class="field full"><span class="label">Gender</span>
      <div class="choice">
        <?php foreach (['female' => 'Female', 'male' => 'Male', 'other' => 'Other'] as $k => $l): ?>
          <label><input type="radio" name="gender" value="<?= $k ?>" required <?= $v['gender'] === $k ? 'checked' : '' ?>><?= $l ?></label>
        <?php endforeach; ?>
      </div></div>
    <div class="field full"><label for="em">Email</label>
      <input id="em" name="email" type="email" required autocomplete="email" value="<?= e($v['email']) ?>" data-avail="<?= e(url('hrms/check_availability.php')) ?>" data-avail-target="#em-status">
      <span id="em-status" class="status-msg" aria-live="polite"></span></div>
    <div class="field"><label for="pw">Password</label><div class="pw"><input id="pw" name="password" type="password" required minlength="8" autocomplete="new-password"><button type="button" aria-label="Show password"><?= icon('eye', 18) ?></button></div><span class="hint">At least 8 characters.</span></div>
    <div class="field"><label for="pw2">Confirm password</label><input id="pw2" name="password_again" type="password" required minlength="8" autocomplete="new-password"></div>
    <div class="full"><button class="btn lg block" type="submit">Create account</button></div>
  </form>
<?php auth_end('<span>Already registered? <a href="' . e(url('hrms/user-login.php')) . '">Sign in</a></span>');
