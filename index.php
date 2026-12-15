<?php
require __DIR__ . '/core/bootstrap.php';
$specs = [];
if (!db_row("SHOW TABLES LIKE 'users'")) redirect('install.php');
try { $specs = db_all('SELECT DISTINCT specilization FROM doctorspecilization WHERE specilization IS NOT NULL ORDER BY specilization'); } catch (Throwable $e) {}
$docCount = (int)db_val('SELECT COUNT(*) FROM doctors');
head_tags('Hospital Response Management System', 'lp');
?>
<a class="skip" href="#main">Skip to content</a>
<header class="lp-nav"><div class="in">
  <a class="lp-brand" href="<?= e(url('index.php')) ?>"><?= brand_mark(38) ?><span><?= e(APP_SHORT) ?><small>Hospital Response Management</small></span></a>
  <nav class="lp-links" aria-label="Primary">
    <a class="hide-s" href="#portals">Sign in</a>
    <a class="hide-s" href="#how">How it works</a>
    <a class="hide-s" href="<?= e(url('contact.php')) ?>">Contact</a>
    <button class="icon-btn" type="button" data-theme-toggle aria-label="Switch colour theme"><span class="t-moon"><?= icon('moon') ?></span><span class="t-sun"><?= icon('sun') ?></span></button>
    <a class="btn sm" href="<?= e(url('hrms/user-login.php')) ?>">Patient sign in</a>
  </nav>
</div></header>

<main id="main">
<section class="lp-hero">
  <div class="in">
    <div>
      <h1>When care is needed, the hospital answers.</h1>
      <p class="lead">Book a doctor in a minute, keep every visit and prescription in one record, and give hospital staff a clear view of who needs what next.</p>
      <div class="lp-cta">
        <a class="btn lg accent" href="<?= e(url('hrms/registration.php')) ?>"><?= icon('plus', 18) ?>Create a patient account</a>
        <a class="btn lg ghost" href="#portals">Sign in to your portal</a>
      </div>
    </div>
    <aside class="lp-call" aria-label="Emergency">
      <small>In an emergency, call</small>
      <b><?= e(EMERGENCY_PHONE) ?></b>
      <p>Online booking is for scheduled visits. For chest pain, severe bleeding or breathing trouble, call now instead of booking.</p>
    </aside>
  </div>
  <svg class="lp-ecg" viewBox="0 0 1200 150" preserveAspectRatio="none" aria-hidden="true">
    <path class="base" d="M0 100 H1200"/>
    <path pathLength="1" d="M0 100 H190 L215 100 L240 60 L268 138 L296 20 L322 100 H470 L492 84 L514 100 H640 L664 70 L690 124 L712 100 H860 L882 84 L904 100 H1010 L1034 60 L1062 138 L1090 20 L1116 100 H1200"/>
  </svg>
</section>

<section class="lp-sec" id="portals">
  <h2>Choose where you're signing in</h2>
  <p class="lead">Each role sees only what it needs, so patients, doctors and administrators never wade through each other's screens.</p>
  <div class="portals">
    <a class="portal" href="<?= e(url('hrms/user-login.php')) ?>">
      <span class="stat-ic"><?= icon('heart', 26) ?></span>
      <h3>Patients</h3>
      <p>Find a doctor by specialization, pick a time, and review your appointments and medical records.</p>
      <span class="go">Patient sign in <?= icon('arrow', 18) ?></span>
    </a>
    <a class="portal" href="<?= e(url('hrms/doctor/index.php')) ?>">
      <span class="stat-ic"><?= icon('stethoscope', 26) ?></span>
      <h3>Doctors</h3>
      <p>See your appointment list, add patients, and record blood pressure, sugar, weight and prescriptions.</p>
      <span class="go">Doctor sign in <?= icon('arrow', 18) ?></span>
    </a>
    <a class="portal" href="<?= e(url('hrms/admin/index.php')) ?>">
      <span class="stat-ic"><?= icon('shield', 26) ?></span>
      <h3>Administrators</h3>
      <p>Manage doctors and specializations, watch appointment volume, run date-range reports and answer queries.</p>
      <span class="go">Admin sign in <?= icon('arrow', 18) ?></span>
    </a>
  </div>
</section>

<section class="lp-sec" id="how">
  <h2>Four steps from "I need to see someone" to the consultation</h2>
  <ol class="steps">
    <li><h3>Register</h3><p>Create a free patient account with your name, city and email.</p></li>
    <li><h3>Choose a specialist</h3><p>Pick a specialization, then a doctor. The consultation fee is shown before you book.</p></li>
    <li><h3>Pick a slot</h3><p>Select a date and a half-hour slot. Slots that are already taken can't be double-booked.</p></li>
    <li><h3>Visit and follow up</h3><p>Your doctor records vitals and prescriptions, and you can read them in your record afterwards.</p></li>
  </ol>
</section>

<?php if ($specs): ?>
<section class="lp-sec">
  <h2>Specializations available<?= $docCount ? ' with ' . $docCount . ' doctors' : '' ?></h2>
  <div class="chips">
    <?php foreach ($specs as $s): ?><span class="chip"><?= e($s['specilization']) ?></span><?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="lp-sec">
  <div class="lp-contact">
    <div>
      <h2>Have a question for the hospital?</h2>
      <p class="lead">Send it through the contact form. An administrator reads every message and replies with a remark you can see on request.</p>
      <p style="margin-top:22px"><a class="btn ghost" href="<?= e(url('contact.php')) ?>"><?= icon('mail', 17) ?>Open the contact form</a></p>
    </div>
    <div class="card">
      <div class="row" style="gap:16px"><span class="stat-ic" style="background:var(--alert-soft);color:var(--alert);width:48px;height:48px;border-radius:14px;display:grid;place-items:center"><?= icon('phone', 22) ?></span>
        <div><b>Emergency line <?= e(EMERGENCY_PHONE) ?></b><p class="muted small">Always call before travelling if someone is seriously unwell.</p></div></div>
    </div>
  </div>
</section>
</main>

<footer class="lp-foot"><div class="in">
  <span>© <?= date('Y') ?> <?= e(APP_NAME) ?></span>
  <span><a href="<?= e(url('contact.php')) ?>">Contact</a> &nbsp;·&nbsp; <a href="<?= e(url('hrms/admin/index.php')) ?>">Staff sign in</a></span>
</div></footer>
<div class="toasts"></div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body></html>
