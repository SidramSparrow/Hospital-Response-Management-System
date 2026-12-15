<?php
declare(strict_types=1);
/**
 * Shared bootstrap: session, database, helpers, auth, CSRF.
 */
define('APP_ROOT', dirname(__DIR__));
require_once APP_ROOT . '/config.php';
date_default_timezone_set(APP_TZ);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
    session_start();
}

/* ---------- Base URL (works in a sub-folder or at the web root) ---------- */
function base_url(): string
{
    static $base = null;
    if ($base !== null) return $base;
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $root   = str_replace('\\', '/', APP_ROOT);
    $name   = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    if ($script !== '' && strpos($script, $root) === 0) {
        $rel  = substr($script, strlen($root));
        $base = substr($name, 0, strlen($name) - strlen($rel));
    } else {
        $base = rtrim(dirname($name), '/');
    }
    return $base = rtrim($base, '/');
}
function url(string $path = ''): string { return base_url() . '/' . ltrim($path, '/'); }
function asset(string $path): string
{
    $f = APP_ROOT . '/assets/' . ltrim($path, '/');
    return url('assets/' . ltrim($path, '/')) . (is_file($f) ? '?v=' . filemtime($f) : '');
}
function redirect(string $path): never
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}
function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/* ---------- Database (prepared statements everywhere) ---------- */
function db(): mysqli
{
    static $con = null;
    if ($con) return $con;
    mysqli_report(MYSQLI_REPORT_OFF);
    $con = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($con->connect_errno) {
        $self = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($self !== 'install.php') {
            http_response_code(503);
            $msg = e($con->connect_error);
            echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Database unavailable</title>'
               . '<body style="font-family:system-ui;max-width:560px;margin:12vh auto;padding:0 20px;line-height:1.55;color:#0e1b2c">'
               . '<h1 style="font-size:1.4rem">The database is not reachable</h1><p>' . $msg . '</p>'
               . '<p>Check the credentials in <code>config.php</code>, make sure MySQL/MariaDB is running, then open '
               . '<a href="' . e(url('install.php')) . '">the installer</a> to create the tables.</p></body>';
            exit;
        }
        return $con;
    }
    $con->set_charset('utf8mb4');
    return $con;
}
function db_run(string $sql, array $params = []): mysqli_stmt|false
{
    $st = db()->prepare($sql);
    if (!$st) { error_log('SQL error: ' . db()->error . ' :: ' . $sql); return false; }
    if ($params) {
        $types = '';
        foreach ($params as $p) $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
        $st->bind_param($types, ...array_values($params));
    }
    if (!$st->execute()) { error_log('SQL error: ' . $st->error); return false; }
    return $st;
}
function db_all(string $sql, array $params = []): array
{
    $st = db_run($sql, $params);
    if (!$st) return [];
    $r = $st->get_result();
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}
function db_row(string $sql, array $params = []): ?array { return db_all($sql, $params)[0] ?? null; }
function db_val(string $sql, array $params = [], $default = 0)
{
    $r = db_row($sql, $params);
    return $r ? array_values($r)[0] : $default;
}
/** Runs INSERT/UPDATE/DELETE. Returns affected rows, or false on failure. */
function db_exec(string $sql, array $params = []): int|false
{
    $st = db_run($sql, $params);
    return $st ? $st->affected_rows : false;
}
function db_id(): int { return (int)db()->insert_id; }

/* ---------- Flash messages ---------- */
function flash(string $type, string $msg): void { $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg]; }
function flashes(): array { $f = $_SESSION['_flash'] ?? []; unset($_SESSION['_flash']); return $f; }

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(24));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(419);
        exit('Your session expired. Go back, reload the page and try again.');
    }
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !defined('NO_CSRF')) csrf_check();

/** POST value as trimmed string. */
function post(string $k, string $default = ''): string { return isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : $default; }
function get(string $k, string $default = ''): string { return isset($_GET[$k]) && is_string($_GET[$k]) ? trim($_GET[$k]) : $default; }
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }

/* ---------- Authentication ---------- */
const ROLES = [
    'patient' => ['login' => 'hrms/user-login.php', 'home' => 'hrms/dashboard.php',        'label' => 'Patient'],
    'doctor'  => ['login' => 'hrms/doctor/index.php', 'home' => 'hrms/doctor/dashboard.php', 'label' => 'Doctor'],
    'admin'   => ['login' => 'hrms/admin/index.php',  'home' => 'hrms/admin/dashboard.php',  'label' => 'Admin'],
];
function auth_id(string $role): int { return (int)($_SESSION['auth'][$role]['id'] ?? 0); }
function auth_name(string $role): string { return (string)($_SESSION['auth'][$role]['name'] ?? ''); }
function auth_email(string $role): string { return (string)($_SESSION['auth'][$role]['email'] ?? ''); }
function auth_login(string $role, int $id, string $name, string $email = ''): void
{
    session_regenerate_id(true);
    $_SESSION['auth'][$role] = ['id' => $id, 'name' => $name, 'email' => $email];
}
function auth_logout(string $role): void
{
    unset($_SESSION['auth'][$role]);
    session_regenerate_id(true);
}
function require_login(string $role): int
{
    if (!auth_id($role)) {
        flash('warn', 'Please sign in to continue.');
        redirect(ROLES[$role]['login']);
    }
    return auth_id($role);
}
function redirect_if_logged_in(string $role): void { if (auth_id($role)) redirect(ROLES[$role]['home']); }

/** Verifies a password against a bcrypt hash or a legacy md5/plain value. */
function password_ok(string $plain, string $stored): bool
{
    if ($stored === '') return false;
    if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon')) return password_verify($plain, $stored);
    if (preg_match('/^[a-f0-9]{32}$/i', $stored)) return hash_equals(strtolower($stored), md5($plain));
    return hash_equals($stored, $plain);
}
function password_make(string $plain): string { return password_hash($plain, PASSWORD_DEFAULT); }
function password_legacy(string $stored): bool { return !str_starts_with($stored, '$2y$') && !str_starts_with($stored, '$argon'); }
function password_problem(string $pw): ?string
{
    if (strlen($pw) < 8) return 'Use at least 8 characters for the password.';
    return null;
}

/** Throttle: returns true if too many failed sign-ins from this session recently. */
function login_throttled(): bool
{
    $a = $_SESSION['_fails'] ?? [];
    $a = array_filter($a, fn($t) => $t > time() - 300);
    $_SESSION['_fails'] = $a;
    return count($a) >= 8;
}
function login_failed(): void { $_SESSION['_fails'][] = time(); }

function client_ip(): string { return (string)($_SERVER['REMOTE_ADDR'] ?? ''); }
/** binary(16) columns hold the textual IP padded with NULs. */
function ip_show($v): string { return rtrim((string)$v, "\0"); }

/* ---------- Formatting ---------- */
function fmt_date($d, string $fmt = 'd M Y'): string
{
    if (!$d || str_starts_with((string)$d, '0000')) return '—';
    $t = strtotime((string)$d);
    return $t ? date($fmt, $t) : e($d);
}
function fmt_datetime($d): string { return fmt_date($d, 'd M Y, h:i A'); }
function money($n): string { return '₹' . number_format((float)$n); }
function initials(string $name): string
{
    $p = preg_split('/\s+/', trim($name)) ?: [];
    $s = '';
    foreach (array_slice($p, 0, 2) as $w) $s .= mb_strtoupper(mb_substr($w, 0, 1));
    return $s ?: '?';
}
function valid_email(string $s): bool { return (bool)filter_var($s, FILTER_VALIDATE_EMAIL); }
function ago($ts): string
{
    $t = strtotime((string)$ts);
    if (!$t) return '—';
    $d = time() - $t;
    if ($d < 3600) return max(1, (int)($d / 60)) . ' min ago';
    if ($d < 86400) return (int)($d / 3600) . ' h ago';
    if ($d < 86400 * 30) return (int)($d / 86400) . ' d ago';
    return date('d M Y', $t);
}

/** Appointment status helper. Returns [label, badge class]. */
function appt_status(array $a): array
{
    if ((int)$a['userStatus'] === 0)   return ['Cancelled by patient', 'bad'];
    if ((int)$a['doctorStatus'] === 0) return ['Cancelled by doctor', 'bad'];
    $t = strtotime($a['appointmentDate'] . ' ' . $a['appointmentTime']);
    if ($t && $t < time()) return ['Completed', 'muted'];
    return ['Confirmed', 'ok'];
}
function appt_active(array $a): bool { return (int)$a['userStatus'] === 1 && (int)$a['doctorStatus'] === 1; }

/** Half-hour slots between 09:00 and 17:30. */
function time_slots(): array
{
    $o = [];
    for ($m = 9 * 60; $m <= 17 * 60 + 30; $m += 30) $o[] = date('g:i A', strtotime(sprintf('%02d:%02d', intdiv($m, 60), $m % 60)));
    return $o;
}

require_once __DIR__ . '/ui.php';
require_once __DIR__ . '/flows.php';
