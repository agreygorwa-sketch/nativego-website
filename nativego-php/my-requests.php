<?php
// My bookings (Flask: my_requests) + cancel action.
require __DIR__ . '/config.php';
$me = require_login();

// POST: cancel a pending request (Flask: cancel_request).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'cancel') {
    csrf_check();
    if ($me['role'] !== 'tourist') {
        render_error(403, 'Not allowed', 'Only tourist accounts can cancel requests.');
    }
    $rid = (int)($_GET['id'] ?? 0);
    $r = q_one('SELECT * FROM requests WHERE id = ? AND tourist_id = ?',
               [$rid, (int)$me['id']]);
    if (!$r) render_error(404, 'Page not found', 'That booking does not exist.');
    if ($r['status'] !== 'pending') {
        flash('Only pending requests can be cancelled.', 'err');
    } else {
        q("UPDATE requests SET status = 'cancelled' WHERE id = ?", [$rid]);
        $p = q_one('SELECT business_name FROM providers WHERE id = ?', [(int)$r['provider_id']]);
        log_activity($me['name'], 'booking_cancelled',
            "Cancelled request #{$rid} (" . ($p['business_name'] ?? '?') . ')');
        flash('Booking request cancelled.', 'ok');
    }
    redirect('my-requests.php');
}

$rows = q_all(
    'SELECT r.*, p.business_name, p.location, p.price_per_day,'
    . ' (SELECT COUNT(*) FROM request_messages m WHERE m.request_id = r.id) AS msg_n'
    . ' FROM requests r JOIN providers p ON p.id = r.provider_id'
    . ' WHERE r.tourist_id = ? ORDER BY r.id DESC', [(int)$me['id']]);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/my_requests.php';
require __DIR__ . '/includes/footer.php';
