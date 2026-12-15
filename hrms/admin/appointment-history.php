<?php
require __DIR__ . '/../../core/bootstrap.php';
require __DIR__ . '/_parts.php';
admin_boot();
$rows = db_all(APPT_SQL . ' ORDER BY a.appointmentDate DESC, a.id DESC');
page_start(['role' => 'admin', 'title' => 'Appointments', 'nav' => 'appts', 'sub' => 'Every appointment booked through the hospital.']);
echo '<div class="card flush">';
echo $rows ? '<div class="card-head"><h2>' . count($rows) . ' appointment' . (count($rows) > 1 ? 's' : '') . '</h2></div>' . appt_table($rows) : empty_state('No appointments yet', 'Bookings made by patients will appear here.', '', 'calendar');
echo '</div>';
page_end();
