<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$rows = db_all('SELECT * FROM doctorslog ORDER BY id DESC LIMIT 500');
page_start(['role' => 'admin', 'title' => 'Doctor sign-ins', 'nav' => 'dlogs', 'sub' => 'Doctor sign-in attempts. Newest 500 shown.']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No sign-ins recorded yet', '', '', 'history'); else: ?>
  <?= table_tools('logs', 'Filter by email, IP or status') ?>
  <div class="table-wrap"><table class="t" id="logs"><thead><tr><th>Account</th><th>IP address</th><th>Signed in</th><th>Signed out</th><th>Result</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr><td><?= e($r['username']) ?></td><td><?= e(ip_show($r['userip'])) ?></td><td class="nowrap"><?= e(fmt_datetime($r['loginTime'])) ?></td>
    <td class="nowrap"><?= e($r['logout'] ?: '—') ?></td><td><?= $r['status'] ? badge('Success', 'ok') : badge('Failed', 'bad') ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
</div>
<?php page_end();
