<?php
// Admin users (Flask: admin_users) — search, role change, activate/deactivate.
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'users';

// --- POST actions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_GET['action'] ?? '';
    $uid = (int)($_GET['id'] ?? 0);
    $u = q_one('SELECT * FROM users WHERE id = ?', [$uid]);
    if (!$u) render_error(404, 'Page not found', 'That user does not exist.');

    if ($action === 'toggle') {
        if ((int)$u['id'] === (int)$me['id']) {
            flash('You cannot deactivate your own account.', 'err');
        } else {
            $new = $u['active'] ? 0 : 1;
            q('UPDATE users SET active = ? WHERE id = ?', [$new, $uid]);
            log_activity($me['name'], 'user_' . ($new ? 'reactivated' : 'deactivated'), $u['name']);
            flash($u['name'] . ($new ? ' reactivated.' : ' deactivated.'), 'ok');
        }
        redirect('users.php');
    }

    if ($action === 'role') {
        $role = $_POST['role'] ?? '';
        if (!in_array($role, ['tourist', 'provider', 'admin'], true)) {
            flash('Invalid role.', 'err');
        } elseif ((int)$u['id'] === (int)$me['id']) {
            flash('You cannot change your own role.', 'err');
        } else {
            q('UPDATE users SET role = ? WHERE id = ?', [$role, $uid]);
            log_activity($me['name'], 'role_changed', $u['name'] . ' → ' . $role);
            flash($u['name'] . ' is now a ' . $role . '.', 'ok');
        }
        redirect('users.php');
    }

    render_error(400, 'Bad request', 'Unknown action.');
}

// --- GET: search + list ---
$q = clean($_GET['q'] ?? '', 80);
if ($q !== '') {
    $users = q_all('SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id',
                   ["%{$q}%", "%{$q}%"]);
} else {
    $users = q_all('SELECT * FROM users ORDER BY id');
}

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/users.php';
require __DIR__ . '/../includes/admin_footer.php';
