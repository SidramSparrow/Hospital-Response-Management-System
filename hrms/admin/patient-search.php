<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$q = get('q');
$rows = $q !== '' ? db_all('SELECT * FROM tblpatient WHERE PatientName LIKE ? OR PatientContno LIKE ? OR PatientEmail LIKE ? ORDER BY PatientName', ["%$q%", "%$q%", "%$q%"]) : [];
page_start(['role' => 'admin', 'title' => 'Search patients', 'nav' => 'search', 'sub' => 'Search by name, phone number or email.']);
?>
<div class="card" style="margin-bottom:18px"><form method="get" class="row"><label class="search" style="flex:1"><?= icon('search', 16) ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Name, phone or email" autofocus aria-label="Search patients"></label><button class="btn" type="submit">Search</button></form></div>
<?php if ($q !== ''): ?><div class="card flush">
  <?php if (!$rows) echo empty_state('No patients found', 'Nothing matched "' . $q . '". Try a shorter search.', '', 'search');
  else echo '<div class="card-head"><h2>' . count($rows) . ' result' . (count($rows) > 1 ? 's' : '') . '</h2></div>' . patients_table($rows); ?></div><?php endif;
page_end();
