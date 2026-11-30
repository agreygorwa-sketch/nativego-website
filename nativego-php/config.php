<?php
/**
 * NativeGo — PHP version (XAMPP + MySQL)
 * ============================================================
 * Core: database connection (PDO MySQL), sessions, CSRF, auth,
 * flash messages, input validation and the shared helpers.
 *
 * DATABASE — MySQL is the real backend. Connection details come
 * from the environment when set, otherwise the XAMPP defaults:
 *   DB_HOST (default 127.0.0.1)  DB_PORT (default 3306)
 *   DB_NAME (default nativego)   DB_USER (default root)
 *   DB_PASS (default empty)
 * For local testing only, DB_DRIVER=sqlite with DB_PATH=<file>
 * switches to a SQLite file. Do not use that in production.
 */
declare(strict_types=1);

// --- error handling: log everything, show a friendly page on failure ---
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// --- sessions: 2-hour lifetime, HttpOnly, SameSite=Lax ---
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.gc_maxlifetime', '7200');
session_set_cookie_params(['lifetime' => 7200, 'httponly' => true, 'samesite' => 'Lax']);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- constants (mirror the Flask app) ---
define('CAT_EMOJI', [
    'Safari Guide' => '🦁', 'Water Sports' => '🌊', 'Mountain Guide' => '⛰️',
    'City Tour' => '🏙️', 'Cultural Experience' => '🥁', 'Fishing' => '🎣',
    'Photography' => '📸',
]);
define('DAYS', ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']);
define('DOC_TYPES', ['National ID', 'Passport', 'Certificate', 'Licence']);
define('REPORT_REASONS', ['No-show', 'Misleading listing', 'Rude or unsafe behaviour',
    'Asked for payment outside NativeGo', 'Fake profile', 'Other']);
define('CONTACT_SUBJECTS', ['General', 'Booking help', 'Provider support', 'Safety concern']);
define('CONTACT_EMAIL', getenv('CONTACT_EMAIL') ?: 'agrey.gorwa@strathmore.edu');
define('UPLOAD_DIR', __DIR__ . '/uploads/verifications');
define('ALLOWED_DOC_EXTS', ['pdf', 'jpg', 'jpeg', 'png']);
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024);
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0777, true);
}

// --- database -----------------------------------------------------------
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $driver = getenv('DB_DRIVER') ?: 'mysql';
    if ($driver === 'sqlite') {
        // Testing only: a local SQLite file. The real backend is MySQL.
        $path = getenv('DB_PATH') ?: (__DIR__ . '/nativego.db');
        $pdo = new PDO('sqlite:' . $path);
    } else {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'nativego';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user, $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => true]
        );
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}

function db_driver(): string
{
    return getenv('DB_DRIVER') ?: 'mysql';
}

/** Run a prepared statement and return the statement. */
function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

/** One row, or null. */
function q_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/** All rows. */
function q_all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

/** A single value (first column of the first row), or null. */
function q_val(string $sql, array $params = [])
{
    $row = q($sql, $params)->fetch(PDO::FETCH_NUM);
    return $row === false ? null : $row[0];
}

// --- output escaping / small helpers -------------------------------------
function e($v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Jinja |length: count for arrays, length for strings. */
function jinja_len($v): int
{
    if (is_array($v)) return count($v);
    return mb_strlen((string)$v);
}

/** Jinja `in`: works for lists and for dict keys. */
function jinja_in($needle, $hay): bool
{
    if (!is_array($hay)) return false;
    return array_key_exists($needle, $hay) || in_array($needle, $hay, true);
}

/** Trim + length-limit an input value (mirror Flask clean()). */
function clean($v, int $max = 500): string
{
    return mb_substr(trim((string)($v ?? '')), 0, $max);
}

function valid_email(string $e): bool
{
    return (bool)preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/', trim($e))
        && mb_strlen($e) <= 120;
}

function now_str(): string
{
    return date('Y-m-d H:i');
}

function today_str(): string
{
    return date('Y-m-d');
}

/** Redirect and stop. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Build a URL with query parameters. */
function url(string $path, array $params = []): string
{
    if (!$params) return $path;
    return $path . '?' . http_build_query($params);
}

// --- flash messages ------------------------------------------------------
function flash(string $msg, string $type = 'ok'): void
{
    $_SESSION['_flashes'][] = ['type' => $type, 'msg' => $msg];
}

function get_flashes(): array
{
    $f = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return $f;
}

// --- CSRF ----------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Abort with 400 when a POST has no (or a wrong) CSRF token. */
function csrf_check(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_SESSION['csrf_token'] ?? '';
        $form = $_POST['_csrf'] ?? '';
        if (!$token || !hash_equals($token, (string)$form)) {
            http_response_code(400);
            render_error(400, 'Bad request', 'CSRF validation failed.');
        }
    }
}

// --- passwords -----------------------------------------------------------
/**
 * Verify a password against a stored hash. The seeded demo accounts were
 * created by Werkzeug (Flask) with pbkdf2:sha256, which PHP's
 * password_verify() does not understand, so those are checked with
 * hash_pbkdf2(). New accounts use password_hash() (bcrypt).
 * Returns 'pbkdf2' when the hash should be upgraded to bcrypt, else true/false.
 */
function check_password(string $password, string $hash)
{
    if (str_starts_with($hash, 'pbkdf2:')) {
        // pbkdf2:sha256:<iterations>$<salt>$<hexhash>
        $parts = explode(':', $hash);
        if (count($parts) !== 3) return false;
        $rest = explode('$', $parts[2]);
        if (count($rest) !== 3) return false;
        [$iters, $salt, $want] = $rest;
        $algo = $parts[1]; // e.g. sha256
        $calc = hash_pbkdf2($algo, $password, $salt, (int)$iters, strlen($want));
        if ($calc === false) return false;
        return hash_equals($want, $calc) ? 'pbkdf2' : false;
    }
    return password_verify($password, $hash);
}

function hash_password(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

// --- auth ----------------------------------------------------------------
function current_user(): ?array
{
    static $me = null;
    static $done = false;
    if ($done) return $me;
    $done = true;
    $uid = $_SESSION['user_id'] ?? null;
    if (!$uid) return null;
    $me = q_one('SELECT * FROM users WHERE id = ?', [(int)$uid]);
    return $me;
}

function require_login(): array
{
    $me = current_user();
    if (!$me || !$me['active']) {
        flash('Please log in first.', 'err');
        $next = $_SERVER['REQUEST_URI'] ?? '';
        if ($next === '' || $next[0] !== '/' || str_starts_with($next, '//')) $next = '';
        redirect(url('login.php', $next !== '' ? ['next' => $next] : []));
    }
    return $me;
}

function require_role(string ...$roles): array
{
    $me = require_login();
    if (!in_array($me['role'], $roles, true)) {
        http_response_code(403);
        render_error(403, 'Not allowed',
            'You are logged in, but your account does not have permission to view this page. '
            . 'If you think this is a mistake, contact the administrator.');
    }
    return $me;
}

// --- login rate limiting: 5 failed attempts per IP per 5 minutes ---------
function _rate_file(): string
{
    return sys_get_temp_dir() . '/nativego_login_attempts.json';
}

function rate_limited(string $ip): bool
{
    $file = _rate_file();
    if (!is_file($file)) return false;
    $data = json_decode((string)@file_get_contents($file), true) ?: [];
    $now = time();
    $hits = array_filter($data[$ip] ?? [], fn($t) => $now - $t < 300);
    return count($hits) >= 5;
}

function record_failed_login(string $ip): void
{
    $file = _rate_file();
    $data = is_file($file) ? (json_decode((string)@file_get_contents($file), true) ?: []) : [];
    $data[$ip][] = time();
    $data[$ip] = array_values(array_filter($data[$ip], fn($t) => time() - $t < 300));
    @file_put_contents($file, json_encode($data), LOCK_EX);
}

function clear_failed_logins(string $ip): void
{
    $file = _rate_file();
    if (!is_file($file)) return;
    $data = json_decode((string)@file_get_contents($file), true) ?: [];
    unset($data[$ip]);
    @file_put_contents($file, json_encode($data), LOCK_EX);
}

// --- activity log / shared queries ---------------------------------------
function log_activity(string $actor, string $action, string $detail = ''): void
{
    q('INSERT INTO activity_log(actor, action, detail, created_at) VALUES(?, ?, ?, ?)',
      [clean($actor, 120), clean($action, 60), clean($detail, 300), now_str()]);
}

function provider_avg(int $pid): array
{
    $row = q_one('SELECT AVG(rating) AS a, COUNT(*) AS n FROM reviews WHERE provider_id = ?', [$pid]);
    $avg = $row['a'] !== null ? round((float)$row['a'], 1) : null;
    return [$avg, (int)$row['n']];
}

function booking_value($price_per_day, $guests): int
{
    return (int)($price_per_day ?: 0) * (int)($guests ?: 1);
}

function availability_text(array $p): string
{
    if (!$p['available']) return 'Currently not taking new bookings.';
    $days = trim((string)($p['availability_days'] ?? ''));
    $note = trim((string)($p['availability_note'] ?? ''));
    $parts = [];
    if ($days !== '') $parts[] = 'Available ' . str_replace(',', ', ', $days);
    if ($note !== '') $parts[] = $note;
    return $parts ? implode(' · ', $parts) : 'Available — message the provider to confirm times.';
}

function my_provider(array $me): ?array
{
    return q_one('SELECT * FROM providers WHERE user_id = ?', [(int)$me['id']]);
}

function admin_badges(): array
{
    $me = current_user();
    if ($me && $me['role'] === 'admin' && $me['active']) {
        return [
            'unread_msgs' => (int)q_val('SELECT COUNT(*) FROM messages WHERE `read` = 0'),
            'open_reports' => (int)q_val("SELECT COUNT(*) FROM reports WHERE status = 'open'"),
        ];
    }
    return ['unread_msgs' => 0, 'open_reports' => 0];
}

// --- error pages ----------------------------------------------------------
function render_error(int $code, string $title, string $message): void
{
    http_response_code($code);
    $page_title = $code . ' · ' . $title;
    // $code, $title and $message are visible to the included view files
    // because require runs inside this function's scope.
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/views/error.php';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// --- security headers ------------------------------------------------------
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
