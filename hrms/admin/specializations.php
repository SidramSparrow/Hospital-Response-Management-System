<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
if (is_post()) {
    if (post('delete') !== '') {
        $id = (int)post('delete');
        $s = db_val('SELECT specilization FROM doctorspecilization WHERE id = ?', [$id], '');
        if ($s !== '' && db_val('SELECT COUNT(*) FROM doctors WHERE specilization = ?', [$s])) flash('err', 'Doctors are still assigned to "' . $s . '". Reassign them first.');
        else { db_exec('DELETE FROM doctorspecilization WHERE id = ?', [$id]); flash('ok', 'Specialization deleted.'); }
    } else {
        $n = post('specialization');
        if ($n === '') flash('err', 'Enter a specialization name.');
        elseif (db_val('SELECT COUNT(*) FROM doctorspecilization WHERE LOWER(specilization) = LOWER(?)', [$n])) flash('err', '"' . $n . '" already exists.');
        else { db_exec('INSERT INTO doctorspecilization (specilization) VALUES (?)', [$n]); flash('ok', 'Specialization added.'); }
    }
    redirect('hrms/admin/specializations.php');
}
$rows = db_all('SELECT s.*, (SELECT COUNT(*) FROM doctors d WHERE d.specilization = s.specilization) AS docs FROM doctorspecilization s ORDER BY s.specilization');
page_start(['role' => 'admin', 'title' => 'Specializations', 'nav' => 'spec', 'sub' => 'The categories patients choose from when booking.']);
?>
<div class="grid g-main">
<section class="card flush">
  <?php if (!$rows): echo empty_state('No specializations', 'Add one with the form.', '', 'tag'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> specializations</h2></div>
  <div class="table-wrap"><table class="t"><thead><tr><th>Name</th><th class="num">Doctors</th><th>Created</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $s): ?><tr><td><b><?= e($s['specilization']) ?></b></td><td class="num"><?= (int)$s['docs'] ?></td><td class="nowrap"><?= e(fmt_date($s['creationDate'])) ?></td>
    <td><div class="acts"><a class="btn sm ghost" href="<?= e(url('hrms/admin/edit-specialization.php?id=' . (int)$s['id'])) ?>"><?= icon('edit', 15) ?>Edit</a>
    <?= action_form(url('hrms/admin/specializations.php'), ['delete' => $s['id']], 'Delete', 'btn sm danger', 'Delete ' . $s['specilization'] . '?') ?></div></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>
</section>
<section class="card"><div class="card-head"><h2>Add specialization</h2></div>
  <form method="post" class="form"><?= csrf_field() ?><div class="field"><label for="s">Name</label><input id="s" name="specialization" type="text" required placeholder="e.g. Cardiologist"></div>
  <button class="btn" type="submit"><?= icon('plus', 16) ?>Add specialization</button></form></section>
</div>
<?php page_end();
