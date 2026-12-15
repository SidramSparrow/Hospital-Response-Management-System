<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
if (is_post() && post('delete') !== '') {
    $id = (int)post('delete');
    db_exec('DELETE FROM appointment WHERE userId = ?', [$id]);
    flash(db_exec('DELETE FROM users WHERE id = ?', [$id]) ? 'ok' : 'err', 'User deleted.');
    redirect('hrms/admin/manage-users.php');
}
$rows = db_all('SELECT * FROM users ORDER BY regDate DESC');
page_start(['role' => 'admin', 'title' => 'Registered users', 'nav' => 'users', 'sub' => 'Patients who created an account on the website.']);
?>
<div class="card flush">
<?php if (!$rows): echo empty_state('No users yet', 'Accounts appear here after patients register.', '', 'users'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> user<?= count($rows) > 1 ? 's' : '' ?></h2></div>
  <?= table_tools('usr', 'Filter by name, city or email') ?>
  <div class="table-wrap"><table class="t" id="usr"><thead><tr><th>User</th><th>City</th><th>Gender</th><th>Registered</th><th data-noexport></th></tr></thead><tbody>
  <?php foreach ($rows as $u): ?>
    <tr><td><div class="who-cell"><?= avatar($u['fullName']) ?><div><b><?= e($u['fullName']) ?></b><small><?= e($u['email']) ?></small></div></div></td>
    <td><?= e($u['city']) ?></td><td><?= e(ucfirst((string)$u['gender'])) ?></td><td class="nowrap"><?= e(fmt_date($u['regDate'])) ?></td>
    <td><div class="acts"><?= action_form(url('hrms/admin/manage-users.php'), ['delete' => $u['id']], 'Delete', 'btn sm danger', 'Delete ' . $u['fullName'] . ' and their appointments?') ?></div></td></tr>
  <?php endforeach; ?></tbody></table></div>
<?php endif; ?>
</div>
<?php page_end();
