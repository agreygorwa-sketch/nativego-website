<?php
// Provider dashboard (Flask: provider_dashboard) + accept / decline /
// complete / availability / document-upload actions.
require __DIR__ . '/config.php';
$me = require_role('provider');

$prov = my_provider($me);
if (!$prov) {
    render_error(404, 'Page not found', 'No provider profile is linked to your account.');
}
$pid = (int)$prov['id'];

// --- POST actions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_GET['action'] ?? '';

    if ($action === 'accept' || $action === 'decline' || $action === 'complete') {
        // Flask: accept_request / decline_request / complete_request.
        $rid = (int)($_GET['id'] ?? 0);
        $r = q_one('SELECT * FROM requests WHERE id = ? AND provider_id = ?', [$rid, $pid]);
        if (!$r) render_error(404, 'Page not found', 'That booking does not exist.');
        $map = ['accept' => ['pending', 'accepted'], 'decline' => ['pending', 'declined'],
                'complete' => ['accepted', 'completed']];
        [$from, $to] = $map[$action];
        if ($r['status'] !== $from) {
            flash('That request cannot be updated from its current state.', 'err');
        } else {
            q('UPDATE requests SET status = ? WHERE id = ?', [$to, $rid]);
            $tour = q_one('SELECT name FROM users WHERE id = ?', [(int)$r['tourist_id']]);
            log_activity($me['name'], 'booking_' . $to,
                "Request #{$rid} (" . ($tour['name'] ?? '?') . ") → {$to}");
            flash('Request ' . $to . '.', 'ok');
        }
        redirect('dashboard.php');
    }

    if ($action === 'availability') {
        // Flask: set_availability (FR-11).
        $available = isset($_POST['available']) ? 1 : 0;
        $days = $_POST['days'] ?? [];
        if (!is_array($days)) $days = [];
        $days = array_values(array_intersect((array)$days, DAYS));
        $note = clean($_POST['note'] ?? '', 200);
        q('UPDATE providers SET available = ?, availability_days = ?, availability_note = ? WHERE id = ?',
          [$available, implode(',', $days), $note, $pid]);
        log_activity($me['name'], 'availability_updated',
            $available ? ('Available ' . implode(',', $days)) : 'Not accepting bookings');
        flash('Availability saved.', 'ok');
        redirect('dashboard.php');
    }

    if ($action === 'upload-doc') {
        // Flask: upload_document (FR-12).
        $doc_type = $_POST['doc_type'] ?? '';
        $file = $_FILES['document'] ?? null;
        if (!in_array($doc_type, DOC_TYPES, true)) {
            flash('Please choose a document type.', 'err');
        } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            flash('Please choose a file to upload.', 'err');
        } elseif ($file['size'] > MAX_UPLOAD_BYTES) {
            flash('File must be 5 MB or smaller.', 'err');
        } else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ALLOWED_DOC_EXTS, true)) {
                flash('Only PDF, JPG and PNG files are allowed.', 'err');
                redirect('dashboard.php');
            }
            $stored = "p{$pid}_" . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $dest = UPLOAD_DIR . '/' . $stored;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                flash('Upload failed. Please try again.', 'err');
                redirect('dashboard.php');
            }
            q('INSERT INTO verification_docs(provider_id, doc_type, filename, original_name, uploaded_at)'
              . ' VALUES(?, ?, ?, ?, ?)',
              [$pid, $doc_type, $stored, clean($file['name'], 200), now_str()]);
            log_activity($me['name'], 'document_uploaded', "{$doc_type}: " . $file['name']);
            flash('Document uploaded for verification.', 'ok');
        }
        redirect('dashboard.php');
    }

    render_error(400, 'Bad request', 'Unknown action.');
}

// --- GET: dashboard data ---
$pending = (int)q_val("SELECT COUNT(*) FROM requests WHERE provider_id = ? AND status = 'pending'", [$pid]);
$accepted = (int)q_val("SELECT COUNT(*) FROM requests WHERE provider_id = ? AND status = 'accepted'", [$pid]);
$completed = (int)q_val("SELECT COUNT(*) FROM requests WHERE provider_id = ? AND status = 'completed'", [$pid]);
$earnings = (int)q_val(
    "SELECT SUM(price_per_day * guests) FROM requests r"
    . ' JOIN providers p ON p.id = r.provider_id'
    . " WHERE r.provider_id = ? AND r.status = 'completed'", [$pid]);
$rows = q_all(
    'SELECT r.*, u.name AS tourist FROM requests r'
    . ' JOIN users u ON u.id = r.tourist_id WHERE r.provider_id = ?'
    . ' ORDER BY r.id DESC LIMIT 20', [$pid]);
$reviews = q_all(
    'SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.tourist_id'
    . ' WHERE r.provider_id = ? ORDER BY r.id DESC LIMIT 10', [$pid]);
$docs = q_all('SELECT * FROM verification_docs WHERE provider_id = ? ORDER BY uploaded_at DESC', [$pid]);
[$avg, $n] = provider_avg($pid);
$days = DAYS;
$days_set = $prov['availability_days'] !== '' ? explode(',', $prov['availability_days']) : [];
$doc_types = DOC_TYPES;

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/provider_dashboard.php';
require __DIR__ . '/includes/footer.php';
