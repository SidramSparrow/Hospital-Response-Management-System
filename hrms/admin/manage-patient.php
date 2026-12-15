<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$rows = db_all('SELECT * FROM tblpatient ORDER BY CreationDate DESC');
page_start(['role' => 'admin', 'title' => 'Patient records', 'nav' => 'patients', 'sub' => 'Patients added by doctors, with their medical history.']);
echo '<div class="card flush">';
if (!$rows) echo empty_state('No patient records', 'Doctors add patients from their portal.', '', 'clipboard');
else echo '<div class="card-head"><h2>' . count($rows) . ' patient' . (count($rows) > 1 ? 's' : '') . '</h2></div>' . patients_table($rows);
echo '</div>';
page_end();
