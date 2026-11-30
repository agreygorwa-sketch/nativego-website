<?php
// Admin verification queue (Flask: admin_verifications) — approve / reject,
// plus document download (?doc=).
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'verifications';

// GET: download a verification document (Flask: verification_doc).
if (isset($_GET['doc'])) {
    $doc_id = (int)$_GET['doc'];
    $d = q_one('SELECT * FROM verification_docs WHERE id = ?', [$doc_id]);
    if (!$d) render_error(404, 'Page not found', 'That document does not exist.');
    $path = UPLOAD_DIR . '/' . $d['filename'];
    if (!is_file($path) || str_contains($d['filename'], '..') || str_contains($d['filename'], '/')) {
        render_error(404, 'Page not found', 'That document file is missing.');
    }
    $mime = match (strtolower(pathinfo($d['original_name'], PATHINFO_EXTENSION))) {
        'pdf' => 'application/pdf',
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        default => 'application/octet-stream',
    };
    header('Content-Type: ' . $mime);
    header('Content-Disposition: attachment; filename="' . str_replace('"', '', $d['original_name']) . '"');
    readfile($path);
    exit;
}

// POST: approve / reject (Flask: verify_provider).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pid = (int)($_GET['id'] ?? 0);
    $decision = $_GET['decision'] ?? '';
    $p = q_one('SELECT * FROM providers WHERE id = ?', [$pid]);
    if (!$p) render_error(404, 'Page not found', 'That provider does not exist.');
    if ($decision === 'approve') {
        q('UPDATE providers SET verified = 1 WHERE id = ?', [$pid]);
        log_activity($me['name'], 'provider_verified', $p['business_name']);
        flash($p['business_name'] . ' is now live on NativeGo.', 'ok');
    } elseif ($decision === 'reject') {
        $owner = q_one('SELECT name FROM users WHERE id = ?', [(int)$p['user_id']]);
        q('DELETE FROM verification_docs WHERE provider_id = ?', [$pid]);
        q('DELETE FROM providers WHERE id = ?', [$pid]);
        log_activity($me['name'], 'provider_rejected',
            $p['business_name'] . ' (owner: ' . ($owner['name'] ?? '?') . ')');
        flash('Application rejected and removed.', 'ok');
    } else {
        render_error(400, 'Bad request', 'Unknown decision.');
    }
    redirect('verifications.php');
}

// GET: queue + all documents.
$pending = q_all(
    'SELECT p.*, u.name AS owner, u.email FROM providers p'
    . ' JOIN users u ON u.id = p.user_id WHERE p.verified = 0 ORDER BY p.id');
$docs = q_all('SELECT * FROM verification_docs ORDER BY uploaded_at DESC');

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/verifications.php';
require __DIR__ . '/../includes/admin_footer.php';
