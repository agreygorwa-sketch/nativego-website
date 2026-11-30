<?php
// Admin providers (Flask: admin_providers) — verify toggle / delete.
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'providers';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_GET['action'] ?? '';
    $pid = (int)($_GET['id'] ?? 0);
    $p = q_one('SELECT * FROM providers WHERE id = ?', [$pid]);
    if (!$p) render_error(404, 'Page not found', 'That provider does not exist.');

    if ($action === 'toggle-verify') {
        $new = $p['verified'] ? 0 : 1;
        q('UPDATE providers SET verified = ? WHERE id = ?', [$new, $pid]);
        log_activity($me['name'], 'provider_' . ($new ? 'verified' : 'unverified'), $p['business_name']);
        flash($p['business_name'] . ($new ? ' verified.' : ' unverified.'), 'ok');
        redirect('providers.php');
    }

    if ($action === 'delete') {
        // Delete the listing and everything attached to it (FR-13).
        q('DELETE FROM request_messages WHERE request_id IN (SELECT id FROM requests WHERE provider_id = ?)', [$pid]);
        q('DELETE FROM requests WHERE provider_id = ?', [$pid]);
        q('DELETE FROM reviews WHERE provider_id = ?', [$pid]);
        q('DELETE FROM favorites WHERE provider_id = ?', [$pid]);
        q('DELETE FROM reports WHERE provider_id = ?', [$pid]);
        q('DELETE FROM verification_docs WHERE provider_id = ?', [$pid]);
        q('DELETE FROM providers WHERE id = ?', [$pid]);
        log_activity($me['name'], 'provider_deleted', $p['business_name']);
        flash($p['business_name'] . ' deleted.', 'ok');
        redirect('providers.php');
    }

    render_error(400, 'Bad request', 'Unknown action.');
}

$providers = q_all(
    'SELECT p.*, (SELECT AVG(rating) FROM reviews r WHERE r.provider_id = p.id) AS avg_r,'
    . ' (SELECT COUNT(*) FROM requests r WHERE r.provider_id = p.id) AS n_b'
    . ' FROM providers p ORDER BY p.id');

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/providers.php';
require __DIR__ . '/../includes/admin_footer.php';
