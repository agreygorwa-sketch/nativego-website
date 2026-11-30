<?php
// Admin reports (Flask: admin_reports) — dismiss / warn / suspend.
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'reports';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $rid = (int)($_GET['id'] ?? 0);
    $action = $_GET['action'] ?? '';
    $r = q_one('SELECT * FROM reports WHERE id = ?', [$rid]);
    if (!$r) render_error(404, 'Page not found', 'That report does not exist.');
    if ($r['status'] !== 'open') {
        flash('That report has already been handled.', 'err');
        redirect('reports.php');
    }
    if (!in_array($action, ['dismiss', 'warn', 'suspend'], true)) {
        render_error(400, 'Bad request', 'Unknown action.');
    }
    $now = now_str();
    if ($action === 'suspend') {
        // Suspend the provider: hide the listing + deactivate the owner account.
        q('UPDATE providers SET verified = 0 WHERE id = ?', [(int)$r['provider_id']]);
        q('UPDATE users SET active = 0 WHERE id = (SELECT user_id FROM providers WHERE id = ?)',
          [(int)$r['provider_id']]);
    }
    q("UPDATE reports SET status = 'closed', action = ?, resolved_at = ? WHERE id = ?",
      [$action, $now, $rid]);
    $p = q_one('SELECT business_name FROM providers WHERE id = ?', [(int)$r['provider_id']]);
    log_activity($me['name'], 'report_' . $action,
        'Report #' . $rid . ' (' . ($p['business_name'] ?? '?') . ')');
    flash('Report closed — ' . $action . 'ed.', 'ok');
    redirect('reports.php');
}

$status = $_GET['status'] ?? 'open';
if (!in_array($status, ['open', 'closed', 'all'], true)) $status = 'open';
$open_n = (int)q_val("SELECT COUNT(*) FROM reports WHERE status = 'open'");
if ($status === 'all') {
    $rows = q_all(
        'SELECT rp.*, p.business_name, u.name AS reporter FROM reports rp'
        . ' JOIN providers p ON p.id = rp.provider_id'
        . ' JOIN users u ON u.id = rp.reporter_id ORDER BY rp.id DESC');
} else {
    $rows = q_all(
        'SELECT rp.*, p.business_name, u.name AS reporter FROM reports rp'
        . ' JOIN providers p ON p.id = rp.provider_id'
        . ' JOIN users u ON u.id = rp.reporter_id WHERE rp.status = ? ORDER BY rp.id DESC',
        [$status]);
}

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/reports.php';
require __DIR__ . '/../includes/admin_footer.php';
