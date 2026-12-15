<?php
require __DIR__ . '/../../core/bootstrap.php';
$did = require_login('doctor');
$q = trim((string)($_GET['q'] ?? ''));
$rows = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $rows = db_all('SELECT * FROM tblpatient WHERE Docid=? AND (PatientName LIKE ? OR PatientContno LIKE ? OR PatientEmail LIKE ?) ORDER BY PatientName', [$did, $like, $like, $like]);
}
page_start(['role' => 'doctor', 'title' => 'Search patients', 'nav' => 'search', 'sub' => 'Find one of your patients by name, phone or email.']);
?>
<form method="get" class="card" style="margin-bottom:18px"><div class="row">
  <label class="search" style="flex:1"><?= icon('search', 16) ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Name, phone or email" aria-label="Search patients" autofocus></label>
  <button class="btn" type="submit">Search</button></div></form>
<?php if ($q !== ''): ?>
<div class="card flush">
  <?php if (!$rows): echo empty_state('No patients found', 'Nothing matches "' . $q . '". Try a shorter search.', '', 'search'); else: ?>
  <div class="card-head"><h2><?= count($rows) ?> result<?= count($rows) > 1 ? 's' : '' ?> for "<?= e($q) ?>"</h2></div>
  <div class="table-wrap"><table class="t"><thead><tr><th>Patient</th><th>Contact</th><th>Gender</th><th class="num">Age</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr>
    <td><div class="who-cell"><?= avatar($r['PatientName']) ?><div><b><?= e($r['PatientName']) ?></b><small><?= e($r['PatientEmail']) ?></small></div></div></td>
    <td><?= e($r['PatientContno']) ?></td><td><?= e($r['PatientGender']) ?></td><td class="num"><?= e($r['PatientAge']) ?></td>
    <td><div class="acts"><a class="btn sm ghost" href="<?= e(url('hrms/doctor/view-patient.php?viewid=' . (int)$r['ID'])) ?>"><?= icon('eye', 15) ?>View</a></div></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>
</div>
<?php endif; page_end();
