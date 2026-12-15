<?php
/**
 * Generic page flows shared by the patient, doctor and admin portals:
 * sign in, sign out, forgot / reset password, change password.
 */
const AUTH_TABLES = [
    'patient' => ['table' => 'users',   'ident' => 'email',    'name' => 'fullName',   'log' => 'userlog',    'email' => 'email'],
    'doctor'  => ['table' => 'doctors', 'ident' => 'docEmail', 'name' => 'doctorName', 'log' => 'doctorslog', 'email' => 'docEmail'],
    'admin'   => ['table' => 'admin',   'ident' => 'username', 'name' => 'username',   'log' => null,         'email' => 'username'],
];

function attempt_login(string $role, string $identity, string $password): bool
{
    $c = AUTH_TABLES[$role];
    $row = db_row("SELECT * FROM {$c['table']} WHERE {$c['ident']} = ? LIMIT 1", [$identity]);
    $ok = $row && password_ok($password, (string)$row['password']);
    if ($c['log']) {
        db_exec("INSERT INTO {$c['log']} (uid, username, userip, status) VALUES (?,?,?,?)",
            [$ok ? (int)$row['id'] : 0, $identity, client_ip(), $ok ? 1 : 0]);
    }
    if (!$ok) return false;
    if (password_legacy((string)$row['password'])) { // quietly upgrade md5 / plaintext to bcrypt
        db_exec("UPDATE {$c['table']} SET password = ? WHERE id = ?", [password_make($password), (int)$row['id']]);
    }
    auth_login($role, (int)$row['id'], (string)$row[$c['name']], (string)$row[$c['email']]);
    return true;
}

function render_login(string $role): void
{
    redirect_if_logged_in($role);
    $err = ''; $ident = '';
    if (is_post()) {
        $ident = post('username');
        if (login_throttled()) {
            $err = 'Too many failed attempts. Wait a few minutes and try again.';
        } elseif (attempt_login($role, $ident, (string)($_POST['password'] ?? ''))) {
            redirect(ROLES[$role]['home']);
        } else {
            login_failed();
            $err = 'That ' . ($role === 'admin' ? 'username' : 'email') . ' and password do not match.';
        }
    }
    $labels = [
        'patient' => ['Patient sign in', 'Welcome back. Sign in to manage your appointments.', 'Email', 'email', 'you@example.com'],
        'doctor'  => ['Doctor sign in', 'Sign in to see your appointments and patients.', 'Email', 'email', 'doctor@hospital.com'],
        'admin'   => ['Administrator sign in', 'Restricted area. Authorised staff only.', 'Username', 'text', 'admin'],
    ][$role];
    auth_start(['title' => $labels[0], 'heading' => $labels[0], 'sub' => $labels[1], 'role' => $role]);
    if ($err) echo '<div class="notice err">' . icon('alert', 18) . '<span>' . e($err) . '</span></div>';
    ?>
      <form method="post" class="form" autocomplete="on">
        <?= csrf_field() ?>
        <div class="field"><label for="u"><?= e($labels[2]) ?></label>
          <input id="u" name="username" type="<?= $labels[3] ?>" required autofocus autocomplete="username" placeholder="<?= e($labels[4]) ?>" value="<?= e($ident) ?>"></div>
        <div class="field"><label for="p">Password</label>
          <div class="pw"><input id="p" name="password" type="password" required autocomplete="current-password"><button type="button" aria-label="Show password"><?= icon('eye', 18) ?></button></div></div>
        <button class="btn lg block" type="submit">Sign in</button>
      </form>
    <?php
    $links = '';
    if ($role !== 'admin') {
        $fp = $role === 'patient' ? 'hrms/forgot-password.php' : 'hrms/doctor/forgot-password.php';
        $links .= '<a href="' . e(url($fp)) . '">Forgot your password?</a>';
    }
    if ($role === 'patient') $links .= '<span>New here? <a href="' . e(url('hrms/registration.php')) . '">Create a patient account</a></span>';
    auth_end($links);
}

function render_logout(string $role): never
{
    $id = auth_id($role);
    $c = AUTH_TABLES[$role];
    if ($id && $c['log']) {
        db_exec("UPDATE {$c['log']} SET logout = ? WHERE uid = ? AND status = 1 AND (logout IS NULL OR logout = '') ORDER BY id DESC LIMIT 1", [date('d-m-Y h:i:s A'), $id]);
    }
    auth_logout($role);
    flash('ok', 'You have been signed out.');
    redirect(ROLES[$role]['login']);
}

function render_forgot(string $role): void
{
    redirect_if_logged_in($role);
    $c = AUTH_TABLES[$role];
    $err = '';
    if (is_post()) {
        if (login_throttled()) $err = 'Too many attempts. Wait a few minutes and try again.';
        else {
            $row = db_row("SELECT id FROM {$c['table']} WHERE {$c['name']} = ? AND {$c['email']} = ? LIMIT 1", [post('fullname'), post('email')]);
            if ($row) {
                $_SESSION['reset'][$role] = ['id' => (int)$row['id'], 'at' => time()];
                redirect($role === 'patient' ? 'hrms/reset-password.php' : 'hrms/doctor/reset-password.php');
            }
            login_failed();
            $err = 'We could not find an account with that name and email.';
        }
    }
    auth_start(['title' => 'Reset password', 'heading' => 'Reset your password', 'sub' => 'Enter the name and email on your account to verify it is you.', 'role' => $role]);
    if ($err) echo '<div class="notice err">' . icon('alert', 18) . '<span>' . e($err) . '</span></div>';
    ?>
      <form method="post" class="form">
        <?= csrf_field() ?>
        <div class="field"><label for="f">Full name</label><input id="f" name="fullname" type="text" required autofocus value="<?= e(post('fullname')) ?>"></div>
        <div class="field"><label for="e">Email</label><input id="e" name="email" type="email" required value="<?= e(post('email')) ?>"></div>
        <button class="btn lg block" type="submit">Continue</button>
      </form>
    <?php
    auth_end('<a href="' . e(url(ROLES[$role]['login'])) . '">Back to sign in</a>');
}

function render_reset(string $role): void
{
    $c = AUTH_TABLES[$role];
    $r = $_SESSION['reset'][$role] ?? null;
    $fp = $role === 'patient' ? 'hrms/forgot-password.php' : 'hrms/doctor/forgot-password.php';
    if (!$r || $r['at'] < time() - 900) { unset($_SESSION['reset'][$role]); flash('warn', 'Verify your details first.'); redirect($fp); }
    $err = '';
    if (is_post()) {
        $pw = (string)($_POST['password'] ?? '');
        if ($e = password_problem($pw)) $err = $e;
        elseif ($pw !== (string)($_POST['confirm'] ?? '')) $err = 'The two passwords do not match.';
        else {
            db_exec("UPDATE {$c['table']} SET password = ? WHERE id = ?", [password_make($pw), $r['id']]);
            unset($_SESSION['reset'][$role]);
            flash('ok', 'Password updated. You can sign in now.');
            redirect(ROLES[$role]['login']);
        }
    }
    auth_start(['title' => 'New password', 'heading' => 'Choose a new password', 'sub' => 'Use at least 8 characters.', 'role' => $role]);
    if ($err) echo '<div class="notice err">' . icon('alert', 18) . '<span>' . e($err) . '</span></div>';
    ?>
      <form method="post" class="form" data-match="password,confirm">
        <?= csrf_field() ?>
        <div class="field"><label for="p">New password</label><div class="pw"><input id="p" name="password" type="password" required minlength="8" autocomplete="new-password"><button type="button" aria-label="Show password"><?= icon('eye', 18) ?></button></div></div>
        <div class="field"><label for="c">Confirm password</label><input id="c" name="confirm" type="password" required minlength="8" autocomplete="new-password"></div>
        <button class="btn lg block" type="submit">Update password</button>
      </form>
    <?php
    auth_end();
}

function render_change_password(string $role): void
{
    $id = require_login($role);
    $c = AUTH_TABLES[$role];
    if (is_post()) {
        $row = db_row("SELECT password FROM {$c['table']} WHERE id = ?", [$id]);
        $new = (string)($_POST['npass'] ?? '');
        if (!$row || !password_ok((string)($_POST['cpass'] ?? ''), (string)$row['password'])) flash('err', 'Your current password is not correct.');
        elseif ($e = password_problem($new)) flash('err', $e);
        elseif ($new !== (string)($_POST['cfpass'] ?? '')) flash('err', 'The new passwords do not match.');
        else {
            $stamp = date('d-m-Y h:i:s A');
            if ($role === 'patient') db_exec('UPDATE users SET password=?, updationDate=NOW() WHERE id=?', [password_make($new), $id]);
            elseif ($role === 'admin') db_exec('UPDATE admin SET password=?, updationDate=? WHERE id=?', [password_make($new), $stamp, $id]);
            else db_exec('UPDATE doctors SET password=? WHERE id=?', [password_make($new), $id]);
            flash('ok', 'Password changed.');
        }
        redirect(ltrim(substr($_SERVER['SCRIPT_NAME'], strlen(base_url())), '/'));
    }
    page_start(['role' => $role, 'title' => 'Change password', 'nav' => 'password', 'sub' => 'Choose a password you do not use anywhere else.']);
    ?>
    <div class="card narrow">
      <form method="post" class="form" data-match="npass,cfpass">
        <?= csrf_field() ?>
        <div class="field"><label for="c">Current password</label><input id="c" name="cpass" type="password" required autocomplete="current-password"></div>
        <div class="field"><label for="n">New password</label><div class="pw"><input id="n" name="npass" type="password" required minlength="8" autocomplete="new-password"><button type="button" aria-label="Show password"><?= icon('eye', 18) ?></button></div><span class="hint">At least 8 characters.</span></div>
        <div class="field"><label for="f">Confirm new password</label><input id="f" name="cfpass" type="password" required minlength="8" autocomplete="new-password"></div>
        <div class="form-actions"><button class="btn" type="submit"><?= icon('lock', 16) ?>Update password</button></div>
      </form>
    </div>
    <?php
    page_end();
}
