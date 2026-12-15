<?php
require __DIR__ . '/core/bootstrap.php';
$err = ''; $sent = false;
$v = ['name' => '', 'email' => '', 'phone' => '', 'msg' => ''];
if (is_post()) {
    $v = ['name' => post('name'), 'email' => post('email'), 'phone' => preg_replace('/\D/', '', post('phone')), 'msg' => post('msg')];
    if ($v['name'] === '' || $v['msg'] === '') $err = 'Enter your name and a message.';
    elseif (!valid_email($v['email'])) $err = 'Enter a valid email address so we can reply.';
    elseif ($v['phone'] !== '' && (strlen($v['phone']) < 7 || strlen($v['phone']) > 12)) $err = 'Phone numbers should be 7 to 12 digits.';
    else {
        db_exec('INSERT INTO tblcontactus (fullname,email,contactno,message) VALUES (?,?,?,?)',
            [$v['name'], $v['email'], (int)($v['phone'] ?: 0), $v['msg']]);
        $sent = true;
    }
}
auth_start(['title' => 'Contact the hospital', 'heading' => 'Contact the hospital', 'sub' => 'Send a question or feedback. An administrator will review it.', 'role' => 'patient', 'wide' => true]);
if ($sent): ?>
  <div class="notice ok"><?= icon('check', 18) ?><span>Message sent. Thank you, <?= e($v['name']) ?>.</span></div>
  <a class="btn" href="<?= e(url('index.php')) ?>">Back to home</a>
<?php else:
  if ($err): ?><div class="notice err"><?= icon('alert', 18) ?><span><?= e($err) ?></span></div><?php endif; ?>
  <form method="post" class="form cols">
    <?= csrf_field() ?>
    <div class="field"><label for="n">Full name <span class="req">*</span></label><input id="n" name="name" type="text" required value="<?= e($v['name']) ?>" autocomplete="name"></div>
    <div class="field"><label for="e">Email <span class="req">*</span></label><input id="e" name="email" type="email" required value="<?= e($v['email']) ?>" autocomplete="email"></div>
    <div class="field full"><label for="p">Phone</label><input id="p" name="phone" type="tel" value="<?= e($v['phone']) ?>" autocomplete="tel"><span class="hint">Optional. Digits only.</span></div>
    <div class="field full"><label for="m">Message <span class="req">*</span></label><textarea id="m" name="msg" required rows="5"><?= e($v['msg']) ?></textarea></div>
    <div class="full"><button class="btn lg" type="submit"><?= icon('mail', 17) ?>Send message</button></div>
  </form>
<?php endif;
auth_end();
