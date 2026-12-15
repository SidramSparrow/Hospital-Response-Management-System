<?php
/**
 * UI helpers: icons, page layouts, navigation, small components, charts.
 */

function icon(string $name, int $size = 20, string $class = ''): string
{
    static $p = [
        'home' => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'grid' => '<rect x="3" y="3" width="7.5" height="9" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="5" rx="1.5"/><rect x="13.5" y="11" width="7.5" height="10" rx="1.5"/><rect x="3" y="15" width="7.5" height="6" rx="1.5"/>',
        'calendar' => '<rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'list' => '<path d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
        'file' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6M16 4.5a3.5 3.5 0 0 1 0 7M18 14.2c2.2.6 3.5 2.6 3.5 5.8"/>',
        'lock' => '<rect x="4" y="10.5" width="16" height="10.5" rx="2"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/>',
        'key' => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M16 7l3 3"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'stethoscope' => '<path d="M6 3v6a4 4 0 0 0 8 0V3M4 3h4M12 3h4M10 13v2a5 5 0 0 0 10 0v-1"/><circle cx="20" cy="12" r="2"/>',
        'activity' => '<path d="M22 12h-4l-3 8L9 4l-3 8H2"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'trash' => '<path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5"/>',
        'edit' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'bell' => '<path d="M6 9a6 6 0 0 1 12 0c0 6 2.5 7.5 2.5 7.5h-17S6 15 6 9M10 20a2 2 0 0 0 4 0"/>',
        'menu' => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'moon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
        'chart' => '<path d="M3 3v18h18M7 15v3M12 9v9M17 12v6"/>',
        'shield' => '<path d="M12 3 4 6v6c0 5 3.4 8.2 8 9 4.6-.8 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'back' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'heart' => '<path d="M12 20.5S3 15 3 8.8A4.8 4.8 0 0 1 12 6.5a4.8 4.8 0 0 1 9 2.3C21 15 12 20.5 12 20.5z"/>',
        'building' => '<path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M16 9h2a2 2 0 0 1 2 2v10M2 21h20M8 8h4M8 12h4M8 16h4"/>',
        'pill' => '<path d="m10.5 20.5-7-7a4.9 4.9 0 0 1 7-7l7 7a4.9 4.9 0 0 1-7 7zM8.5 8.5l7 7"/>',
        'tag' => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1"/>',
        'inbox' => '<path d="M3 13l3-8h12l3 8v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1zM3 13h5a4 4 0 0 0 8 0h5"/>',
        'history' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 8v4l3 2"/>',
        'alert' => '<path d="M12 3 2 20h20zM12 10v4M12 17.5h.01"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5h.01"/>',
        'cross' => '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
        'print' => '<path d="M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a1 1 0 0 1-1 1h-2M6 14h12v7H6z"/>',
        'eyeoff' => '<path d="M3 3l18 18M10.6 6.1A9.7 9.7 0 0 1 12 6c6.5 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.3 7.7A16.6 16.6 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 4.3-1"/>',
    ];
    $body = $p[$name] ?? $p['info'];
    return '<svg class="ic ' . e($class) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

/** Navigation per role. Each item: key => [label, href, icon]. A string value starts a group heading. */
function nav_items(string $role): array
{
    switch ($role) {
        case 'patient': return [
            'dashboard' => ['Overview', 'hrms/dashboard.php', 'grid'],
            'book'      => ['Book appointment', 'hrms/book-appointment.php', 'plus'],
            'history'   => ['My appointments', 'hrms/appointment-history.php', 'calendar'],
            'records'   => ['Medical records', 'hrms/manage-medhistory.php', 'file'],
            'g1'        => 'Account',
            'profile'   => ['Profile', 'hrms/edit-profile.php', 'user'],
            'email'     => ['Change email', 'hrms/change-email.php', 'mail'],
            'password'  => ['Change password', 'hrms/change-password.php', 'lock'],
        ];
        case 'doctor': return [
            'dashboard' => ['Overview', 'hrms/doctor/dashboard.php', 'grid'],
            'history'   => ['Appointments', 'hrms/doctor/appointment-history.php', 'calendar'],
            'g1'        => 'Patients',
            'add'       => ['Add patient', 'hrms/doctor/add-patient.php', 'plus'],
            'patients'  => ['My patients', 'hrms/doctor/manage-patient.php', 'users'],
            'search'    => ['Search patients', 'hrms/doctor/search.php', 'search'],
            'g2'        => 'Account',
            'profile'   => ['Profile', 'hrms/doctor/edit-profile.php', 'user'],
            'password'  => ['Change password', 'hrms/doctor/change-password.php', 'lock'],
        ];
        default: return [
            'dashboard' => ['Overview', 'hrms/admin/dashboard.php', 'grid'],
            'g1'        => 'People',
            'doctors'   => ['Doctors', 'hrms/admin/manage-doctors.php', 'stethoscope'],
            'adddoctor' => ['Add doctor', 'hrms/admin/add-doctor.php', 'plus'],
            'users'     => ['Registered users', 'hrms/admin/manage-users.php', 'users'],
            'patients'  => ['Patient records', 'hrms/admin/manage-patient.php', 'clipboard'],
            'search'    => ['Search patients', 'hrms/admin/patient-search.php', 'search'],
            'g2'        => 'Operations',
            'appts'     => ['Appointments', 'hrms/admin/appointment-history.php', 'calendar'],
            'spec'      => ['Specializations', 'hrms/admin/specializations.php', 'tag'],
            'reports'   => ['Reports', 'hrms/admin/between-dates-reports.php', 'chart'],
            'g3'        => 'Inbox',
            'unread'    => ['Unread queries', 'hrms/admin/unread-queries.php', 'inbox'],
            'read'      => ['Answered queries', 'hrms/admin/read-query.php', 'check'],
            'g4'        => 'Security',
            'ulogs'     => ['User sign-ins', 'hrms/admin/user-logs.php', 'history'],
            'dlogs'     => ['Doctor sign-ins', 'hrms/admin/doctor-logs.php', 'history'],
            'password'  => ['Change password', 'hrms/admin/change-password.php', 'lock'],
        ];
    }
}

function head_tags(string $title, string $bodyClass = ''): void
{
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<meta name="color-scheme" content="light dark">
<title><?= e($title) ?> · <?= e(APP_SHORT) ?></title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230b7a75'/%3E%3Cpath d='M13 6h6v7h7v6h-7v7h-6v-7H6v-6h7z' fill='%23fff'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<script>try{var t=localStorage.getItem('hrms-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}</script>
</head>
<body class="<?= e($bodyClass) ?>">
<?php
}

function brand_mark(int $size = 34): string
{
    return '<span class="brand-mark" style="width:' . $size . 'px;height:' . $size . 'px">'
        . '<svg viewBox="0 0 32 32" width="' . (int)($size * .62) . '" height="' . (int)($size * .62) . '" aria-hidden="true"><path d="M13 4h6v8h8v6h-8v8h-6v-8H5v-6h8z" fill="currentColor"/></svg></span>';
}

/**
 * Dashboard page chrome.
 * opts: role, title, nav (active key), sub (subtitle), actions (html), back (url)
 */
function page_start(array $o): void
{
    $role = $o['role'];
    $GLOBALS['_page_role'] = $role;
    head_tags($o['title'], 'app role-' . $role);
    $items = nav_items($role);
    $name  = auth_name($role) ?: ROLES[$role]['label'];
    $unread = $role === 'admin' ? (int)db_val('SELECT COUNT(*) FROM tblcontactus WHERE IsRead IS NULL') : 0;
    ?>
<a class="skip" href="#main">Skip to content</a>
<div class="shell">
  <aside class="side" id="side" aria-label="Main navigation">
    <a class="side-brand" href="<?= e(url(ROLES[$role]['home'])) ?>">
      <?= brand_mark() ?>
      <span><b><?= e(APP_SHORT) ?></b><small><?= e(ROLES[$role]['label']) ?> portal</small></span>
    </a>
    <nav class="side-nav">
      <?php foreach ($items as $key => $it):
        if (is_string($it)) { echo '<p class="side-group">' . e($it) . '</p>'; continue; }
        [$label, $href, $ic] = $it; ?>
        <a href="<?= e(url($href)) ?>" class="<?= ($o['nav'] ?? '') === $key ? 'on' : '' ?>"<?= ($o['nav'] ?? '') === $key ? ' aria-current="page"' : '' ?>>
          <?= icon($ic, 18) ?><span><?= e($label) ?></span>
          <?php if ($key === 'unread' && $unread): ?><em class="count"><?= $unread ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a href="<?= e(url('hrms/' . ($role === 'patient' ? '' : $role . '/') . 'logout.php')) ?>" class="signout"><?= icon('logout', 18) ?><span>Sign out</span></a>
    </div>
  </aside>
  <div class="scrim" data-close-side></div>

  <div class="stage">
    <header class="top">
      <button class="icon-btn only-narrow" type="button" data-open-side aria-label="Open menu"><?= icon('menu') ?></button>
      <div class="top-title"><?= e($o['title']) ?></div>
      <div class="top-actions">
        <?php if ($role === 'patient'): ?>
          <a class="btn sm accent only-wide" href="<?= e(url('hrms/book-appointment.php')) ?>"><?= icon('plus', 16) ?>Book appointment</a>
        <?php endif; ?>
        <button class="icon-btn" type="button" data-theme-toggle aria-label="Switch colour theme"><span class="t-moon"><?= icon('moon') ?></span><span class="t-sun"><?= icon('sun') ?></span></button>
        <div class="who">
          <span class="avatar"><?= e(initials($name)) ?></span>
          <span class="who-name only-wide"><?= e($name) ?></span>
        </div>
      </div>
    </header>
    <main id="main" class="main">
      <?= render_flashes() ?>
      <div class="page-head">
        <div>
          <?php if (!empty($o['back'])): ?><a class="crumb" href="<?= e(url($o['back'])) ?>"><?= icon('back', 15) ?>Back</a><?php endif; ?>
          <h1><?= e($o['heading'] ?? $o['title']) ?></h1>
          <?php if (!empty($o['sub'])): ?><p class="sub"><?= e($o['sub']) ?></p><?php endif; ?>
        </div>
        <?php if (!empty($o['actions'])): ?><div class="page-actions"><?= $o['actions'] ?></div><?php endif; ?>
      </div>
<?php
}

function page_end(): void
{
    ?>
    </main>
    <footer class="foot">© <?= date('Y') ?> <?= e(APP_NAME) ?></footer>
  </div>
</div>
<div class="toasts" aria-live="polite"></div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
<?php
}

function render_flashes(): string
{
    $out = '';
    foreach (flashes() as $f) {
        $ic = ['ok' => 'check', 'err' => 'alert', 'warn' => 'alert', 'info' => 'info'][$f['type']] ?? 'info';
        $out .= '<div class="notice ' . e($f['type']) . '" role="status">' . icon($ic, 18) . '<span>' . e($f['msg']) . '</span><button type="button" class="notice-x" aria-label="Dismiss">' . icon('x', 16) . '</button></div>';
    }
    return $out;
}

/**
 * Sign-in / registration pages (split screen).
 * opts: title, heading, sub, role, wide
 */
function auth_start(array $o): void
{
    head_tags($o['title'], 'auth');
    $role = $o['role'] ?? 'patient';
    $copy = [
        'patient' => ['Care that answers quickly.', 'Book visits, follow your appointments and keep your health records in one place.'],
        'doctor'  => ['Your patients, in order.', 'See today\'s appointments, keep patient histories up to date and record vitals as you go.'],
        'admin'   => ['The whole hospital at a glance.', 'Manage doctors, specializations, appointments and patient queries from one console.'],
    ][$role];
    ?>
<a class="skip" href="#main">Skip to content</a>
<div class="auth-wrap">
  <section class="auth-art" aria-hidden="true">
    <a class="auth-logo" href="<?= e(url('index.php')) ?>"><?= brand_mark(38) ?><span><?= e(APP_NAME) ?></span></a>
    <div class="auth-copy">
      <h2><?= e($copy[0]) ?></h2>
      <p><?= e($copy[1]) ?></p>
    </div>
    <svg class="ecg" viewBox="0 0 600 120" preserveAspectRatio="none"><path d="M0 70 H120 L140 70 L155 30 L175 105 L195 10 L215 70 H330 L345 58 L360 70 H430 L445 45 L462 92 L478 70 H600" pathLength="1"/></svg>
  </section>
  <main id="main" class="auth-main">
    <div class="auth-card<?= !empty($o['wide']) ? ' wide' : '' ?>">
      <div class="auth-top">
        <a class="crumb" href="<?= e(url('index.php')) ?>"><?= icon('back', 15) ?>Home</a>
        <button class="icon-btn" type="button" data-theme-toggle aria-label="Switch colour theme"><span class="t-moon"><?= icon('moon') ?></span><span class="t-sun"><?= icon('sun') ?></span></button>
      </div>
      <h1><?= e($o['heading']) ?></h1>
      <?php if (!empty($o['sub'])): ?><p class="sub"><?= e($o['sub']) ?></p><?php endif; ?>
      <?= render_flashes() ?>
<?php
}

function auth_end(string $links = ''): void
{
    ?>
      <?php if ($links): ?><div class="auth-links"><?= $links ?></div><?php endif; ?>
    </div>
  </main>
</div>
<div class="toasts" aria-live="polite"></div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
<?php
}

/* ---------- Small components ---------- */
function badge(string $text, string $tone = 'muted'): string { return '<span class="badge ' . e($tone) . '">' . e($text) . '</span>'; }
function avatar(string $name, string $tone = ''): string { return '<span class="avatar ' . e($tone) . '">' . e(initials($name)) . '</span>'; }

function stat_tile(string $label, $value, string $ic, string $tone = 'teal', string $href = '', string $note = ''): string
{
    $tag = $href ? 'a href="' . e(url($href)) . '"' : 'div';
    $end = $href ? 'a' : 'div';
    return '<' . $tag . ' class="stat ' . e($tone) . '"><span class="stat-ic">' . icon($ic, 22) . '</span><span class="stat-body"><span class="stat-v">' . e($value) . '</span><span class="stat-l">' . e($label) . '</span>'
        . ($note ? '<span class="stat-n">' . e($note) . '</span>' : '') . '</span></' . $end . '>';
}

function empty_state(string $title, string $text = '', string $actionHtml = '', string $ic = 'inbox'): string
{
    return '<div class="empty">' . icon($ic, 34) . '<h3>' . e($title) . '</h3>' . ($text ? '<p>' . e($text) . '</p>' : '') . $actionHtml . '</div>';
}

/** Confirm-delete link/button (needs POST for safety). Renders a small form. */
function action_form(string $action, array $fields, string $label, string $class = 'btn sm danger', string $confirm = '', string $ic = 'trash'): string
{
    $h = '<form method="post" action="' . e($action) . '" class="inline"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . csrf_field();
    foreach ($fields as $k => $v) $h .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    return $h . '<button class="' . e($class) . '" type="submit">' . icon($ic, 15) . e($label) . '</button></form>';
}

/* ---------- Charts (inline SVG, no libraries) ---------- */
function chart_bars(array $labels, array $values, string $unit = ''): string
{
    $n = max(1, count($values));
    $max = max(4, (int)ceil(max($values ?: [1]) / 4) * 4);
    $w = 520; $h = 210; $padL = 30; $padB = 28; $padT = 14;
    $cw = ($w - $padL) / $n; $bw = min(46, $cw * .55);
    $ch = $h - $padB - $padT;
    $svg = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="Bar chart">';
    $steps = 4;
    for ($i = 0; $i <= $steps; $i++) {
        $y = $padT + $ch - ($ch * $i / $steps);
        $v = (int)round($max * $i / $steps);
        $svg .= '<line class="grid" x1="' . $padL . '" x2="' . $w . '" y1="' . $y . '" y2="' . $y . '"/><text class="axis" x="' . ($padL - 6) . '" y="' . ($y + 4) . '" text-anchor="end">' . $v . '</text>';
    }
    foreach ($values as $i => $v) {
        $bh = $ch * ($v / $max);
        $x = $padL + $cw * $i + ($cw - $bw) / 2;
        $y = $padT + $ch - $bh;
        $svg .= '<g class="bar"><rect x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="' . round($bw, 1) . '" height="' . round(max($bh, 1), 1) . '" rx="5"><title>' . e($labels[$i] . ': ' . $v . $unit) . '</title></rect>'
              . '<text class="val" x="' . round($x + $bw / 2, 1) . '" y="' . round($y - 6, 1) . '" text-anchor="middle">' . ($v ?: '') . '</text>'
              . '<text class="axis" x="' . round($x + $bw / 2, 1) . '" y="' . ($h - 8) . '" text-anchor="middle">' . e($labels[$i]) . '</text></g>';
    }
    return $svg . '</svg>';
}

/** Horizontal ranked bars (clearer than a donut for many categories). */
function chart_rank(array $rows, string $labelKey, string $valueKey): string
{
    if (!$rows) return '';
    $max = max(1, max(array_map(fn($r) => (int)$r[$valueKey], $rows)));
    $o = '<ul class="rank">';
    foreach ($rows as $r) {
        $v = (int)$r[$valueKey];
        $o .= '<li><span class="rank-l">' . e($r[$labelKey]) . '</span><span class="rank-bar"><i style="width:' . round($v / $max * 100) . '%"></i></span><b>' . $v . '</b></li>';
    }
    return $o . '</ul>';
}

/** Table toolbar (client-side filter + CSV export). */
function table_tools(string $tableId, string $placeholder = 'Filter this list', bool $csv = true): string
{
    return '<div class="tools"><label class="search">' . icon('search', 16) . '<input type="search" data-filter="#' . e($tableId) . '" placeholder="' . e($placeholder) . '" aria-label="' . e($placeholder) . '"></label>'
        . ($csv ? '<button class="btn sm ghost" type="button" data-csv="#' . e($tableId) . '">' . icon('download', 15) . 'Export CSV</button>' : '') . '</div>';
}
