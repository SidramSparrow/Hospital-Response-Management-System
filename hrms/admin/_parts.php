<?php
/** Shared fragments for admin pages. */
function admin_boot(): void { require_login('admin'); }

function appt_table(array $rows, string $id = 'appts'): string
{
    ob_start(); ?>
    <?= table_tools($id, 'Filter by patient, doctor, date or status') ?>
    <div class="table-wrap"><table class="t" id="<?= e($id) ?>">
      <thead><tr><th>Patient</th><th>Doctor</th><th>Specialization</th><th>Date and time</th><th class="num">Fee</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $a): [$label, $tone] = appt_status($a); ?>
        <tr>
          <td><div class="who-cell"><?= avatar($a['pname']) ?><b><?= e($a['pname']) ?></b></div></td>
          <td>Dr. <?= e($a['docname']) ?></td>
          <td><?= e($a['doctorSpecialization']) ?></td>
          <td class="nowrap"><?= e(fmt_date($a['appointmentDate'])) ?> <span class="muted small"><?= e($a['appointmentTime']) ?></span></td>
          <td class="num"><?= e(money($a['consultancyFees'])) ?></td>
          <td><?= badge($label, $tone) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
    <?php return ob_get_clean();
}

function patients_table(array $rows, string $id = 'pts'): string
{
    ob_start(); ?>
    <?= table_tools($id, 'Filter patients') ?>
    <div class="table-wrap"><table class="t" id="<?= e($id) ?>">
      <thead><tr><th>Patient</th><th>Contact</th><th>Gender</th><th class="num">Age</th><th>Registered</th><th data-noexport></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $p): ?>
        <tr>
          <td><div class="who-cell"><?= avatar($p['PatientName']) ?><div><b><?= e($p['PatientName']) ?></b><small><?= e($p['PatientEmail']) ?></small></div></div></td>
          <td><?= e($p['PatientContno']) ?></td>
          <td><?= e(ucfirst((string)$p['PatientGender'])) ?></td>
          <td class="num"><?= e($p['PatientAge']) ?></td>
          <td class="nowrap"><?= e(fmt_date($p['CreationDate'])) ?></td>
          <td><div class="acts"><a class="btn sm ghost" href="<?= e(url('hrms/admin/view-patient.php?viewid=' . (int)$p['ID'])) ?>"><?= icon('eye', 15) ?>View</a></div></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
    <?php return ob_get_clean();
}

const APPT_SQL = 'SELECT a.*, d.doctorName AS docname, u.fullName AS pname FROM appointment a
    JOIN doctors d ON d.id = a.doctorId JOIN users u ON u.id = a.userId';

function doctor_form(array $d, array $specs, bool $isNew): void
{ ?>
  <form method="post" class="form cols">
    <?= csrf_field() ?>
    <div class="field"><label for="sp">Specialization</label>
      <select id="sp" name="specialization" required><option value="">Select specialization</option>
        <?php foreach ($specs as $s): ?><option <?= $d['specilization'] === $s['specilization'] ? 'selected' : '' ?>><?= e($s['specilization']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="nm">Doctor name</label><input id="nm" name="docname" type="text" required value="<?= e($d['doctorName']) ?>"></div>
    <div class="field full"><label for="ad">Clinic address</label><textarea id="ad" name="address" rows="3" required><?= e($d['address']) ?></textarea></div>
    <div class="field"><label for="fe">Consultancy fee (₹)</label><input id="fe" name="fees" type="number" min="0" required value="<?= e($d['docFees']) ?>"></div>
    <div class="field"><label for="ct">Contact number</label><input id="ct" name="contact" type="tel" required value="<?= e($d['contactno']) ?>"></div>
    <div class="field <?= $isNew ? '' : 'full' ?>"><label for="em">Email (sign-in)</label><input id="em" name="email" type="email" required value="<?= e($d['docEmail']) ?>"></div>
    <?php if ($isNew): ?>
    <div class="field"><label for="pw">Password</label><div class="pw"><input id="pw" name="password" type="password" required minlength="8" autocomplete="new-password"><button type="button" aria-label="Show password"><?= icon('eye', 18) ?></button></div><span class="hint">At least 8 characters.</span></div>
    <?php endif; ?>
    <div class="full form-actions"><button class="btn" type="submit"><?= icon('check', 16) ?><?= $isNew ? 'Add doctor' : 'Save changes' ?></button>
      <a class="btn ghost" href="<?= e(url('hrms/admin/manage-doctors.php')) ?>">Cancel</a></div>
  </form>
<?php }

/** Validates doctor POST data. Returns [data, error]. */
function doctor_input(bool $isNew): array
{
    $d = ['specilization' => post('specialization'), 'doctorName' => post('docname'), 'address' => post('address'),
          'docFees' => post('fees'), 'contactno' => preg_replace('/\D/', '', post('contact')), 'docEmail' => post('email')];
    if ($d['specilization'] === '' || $d['doctorName'] === '' || $d['address'] === '') return [$d, 'Fill in every field.'];
    if (!ctype_digit($d['docFees'])) return [$d, 'Enter the fee as a whole number.'];
    if (strlen($d['contactno']) < 7 || strlen($d['contactno']) > 15) return [$d, 'Enter a contact number with 7 to 15 digits.'];
    if (!valid_email($d['docEmail'])) return [$d, 'Enter a valid email address.'];
    if ($isNew && ($e = password_problem((string)($_POST['password'] ?? '')))) return [$d, $e];
    return [$d, ''];
}
