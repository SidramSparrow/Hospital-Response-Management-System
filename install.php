<?php
/**
 * One-time installer: creates the database and tables, then locks itself.
 * Open http://localhost/<folder>/install.php once, after setting config.php.
 */
require __DIR__ . '/core/bootstrap.php';
mysqli_report(MYSQLI_REPORT_OFF);
$log = []; $ok = false; $already = false; $err = '';

$srv = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($srv->connect_errno) {
    $err = 'Cannot reach the database server: ' . $srv->connect_error . '. Check DB_HOST, DB_USER and DB_PASS in config.php.';
} else {
    $name = preg_replace('/[^A-Za-z0-9_]/', '', DB_NAME);
    $exists = $srv->query("SHOW TABLES FROM `$name` LIKE 'users'");
    $already = $exists && $exists->num_rows > 0;
    if (!$already && is_post()) {
        $srv->query("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $srv->select_db($name);
        $srv->set_charset('utf8mb4');
        $sql = file_get_contents(__DIR__ . '/database/hms.sql');
        if ($srv->multi_query($sql)) {
            do { if ($r = $srv->store_result()) $r->free(); } while ($srv->more_results() && $srv->next_result());
        }
        if ($srv->errno) $err = 'Import failed: ' . $srv->error;
        else { $ok = true; }
    }
}
auth_start(['title' => 'Install', 'heading' => 'Set up the database', 'sub' => 'Creates the "' . DB_NAME . '" database with demo data so you can sign in straight away.', 'role' => 'admin']);
if ($err): ?><div class="notice err"><?= icon('alert', 18) ?><span><?= e($err) ?></span></div><?php endif;
if ($ok): ?>
  <div class="notice ok"><?= icon('check', 18) ?><span>Database installed.</span></div>
  <div class="card" style="margin-bottom:18px">
    <p class="label" style="margin-bottom:10px">Demo sign-ins</p>
    <dl class="dl" style="grid-template-columns:110px 1fr">
      <dt>Admin</dt><dd>admin / Test@12345</dd>
      <dt>Patient</dt><dd>test@gmail.com / Test@123</dd>
      <dt>Doctor</dt><dd>test@demo.com / Test@123</dd>
    </dl>
  </div>
  <a class="btn lg block" href="<?= e(url('index.php')) ?>">Open the application</a>
<?php elseif ($already): ?>
  <div class="notice info"><?= icon('info', 18) ?><span>The database is already installed, so this page is locked. You can delete <code>install.php</code>.</span></div>
  <a class="btn lg block" href="<?= e(url('index.php')) ?>">Open the application</a>
<?php elseif (!$err || is_post()): ?>
  <form method="post"><?= csrf_field() ?><button class="btn lg block" type="submit">Install database</button></form>
<?php endif;
auth_end();
