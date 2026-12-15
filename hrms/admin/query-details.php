<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$id = (int)get('id');
$q = db_row('SELECT * FROM tblcontactus WHERE id = ?', [$id]);
if (!$q) { flash('err', 'Query not found.'); redirect('hrms/admin/unread-queries.php'); }
if (is_post()) {
    if (post('delete') !== '') { db_exec('DELETE FROM tblcontactus WHERE id = ?', [$id]); flash('ok', 'Query deleted.'); redirect('hrms/admin/unread-queries.php'); }
    if (post('remark') === '') { flash('err', 'Write a remark before saving.'); redirect('hrms/admin/query-details.php?id=' . $id); }
    db_exec('UPDATE tblcontactus SET AdminRemark = ?, IsRead = 1 WHERE id = ?', [post('remark'), $id]);
    flash('ok', 'Remark saved and query marked as answered.');
    redirect('hrms/admin/read-query.php');
}
page_start(['role' => 'admin', 'title' => 'Query details', 'nav' => $q['IsRead'] ? 'read' : 'unread', 'back' => 'hrms/admin/' . ($q['IsRead'] ? 'read-query.php' : 'unread-queries.php'), 'heading' => 'Message from ' . $q['fullname']]);
?>
<div class="grid g-main">
<section class="card"><div class="card-head"><h2>Message</h2><?= $q['IsRead'] ? badge('Answered', 'ok') : badge('Unread', 'warn') ?></div>
  <dl class="dl"><dt>Name</dt><dd><?= e($q['fullname']) ?></dd><dt>Email</dt><dd><a href="mailto:<?= e($q['email']) ?>"><?= e($q['email']) ?></a></dd>
  <dt>Phone</dt><dd><?= e($q['contactno']) ?></dd><dt>Received</dt><dd><?= e(fmt_datetime($q['PostingDate'])) ?></dd>
  <dt>Message</dt><dd style="font-weight:400"><?= nl2br(e($q['message'])) ?></dd></dl></section>
<section class="card"><div class="card-head"><h2>Admin remark</h2></div>
  <form method="post" class="form"><?= csrf_field() ?>
  <div class="field"><label for="r">Remark</label><textarea id="r" name="remark" rows="6" required><?= e($q['AdminRemark']) ?></textarea>
    <?php if ($q['LastupdationDate']): ?><span class="hint">Last updated <?= e(fmt_datetime($q['LastupdationDate'])) ?></span><?php endif; ?></div>
  <div class="form-actions"><button class="btn" type="submit"><?= icon('check', 16) ?>Save and mark answered</button></div></form>
  <div style="margin-top:14px"><?= action_form(url('hrms/admin/query-details.php?id=' . $id), ['delete' => 1], 'Delete query', 'btn sm danger', 'Delete this query?') ?></div></section>
</div>
<?php page_end();
