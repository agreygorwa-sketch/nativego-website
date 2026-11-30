<?php
// Log in (Flask: login).
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (rate_limited($ip)) {
        flash('Too many failed attempts. Try again in a few minutes.', 'err');
        http_response_code(429);
        $me = current_user();
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/views/login.php';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    $email = strtolower(clean($_POST['email'] ?? '', 120));
    $pw = $_POST['password'] ?? '';
    $u = q_one('SELECT * FROM users WHERE email = ?', [$email]);
    $ok = false;
    $upgrade = false;
    if ($u && $u['active']) {
        $res = check_password($pw, $u['password']);
        if ($res === 'pbkdf2') { $ok = true; $upgrade = true; }
        elseif ($res === true) { $ok = true; }
    }
    if ($ok) {
        clear_failed_logins($ip);
        // One-way upgrade: a Werkzeug pbkdf2 hash becomes a bcrypt hash.
        if ($upgrade) {
            q('UPDATE users SET password = ? WHERE id = ?', [hash_password($pw), (int)$u['id']]);
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        flash('Karibu, ' . $u['name'] . '!', 'ok');
        $next = $_GET['next'] ?? '';
        if ($next === '' || $next[0] !== '/' || str_starts_with($next, '//')) {
            $next = 'index.php';
        }
        redirect($next);
    }
    record_failed_login($ip);
    flash('Wrong email or password.', 'err');
}
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/login.php';
require __DIR__ . '/includes/footer.php';
