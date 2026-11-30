<?php
// Booking detail (Flask: booking_detail) + cancel / message actions.
require __DIR__ . '/config.php';
$me = require_login();

$rid = (int)($_GET['id'] ?? 0);
$r = q_one(
    'SELECT r.*, p.business_name, p.location, p.price_per_day, p.phone,'
    . ' u.name AS tourist'
    . ' FROM requests r'
    . ' JOIN providers p ON p.id = r.provider_id'
    . ' JOIN users u ON u.id = r.tourist_id WHERE r.id = ?', [$rid]);

if (!$r) {
    render_error(404, 'Page not found', 'That booking does not exist.');
}
if ($me['role'] === 'tourist' && (int)$r['tourist_id'] !== (int)$me['id']) {
    render_error(403, 'Not allowed', 'That booking belongs to someone else.');
}
if ($me['role'] === 'provider') {
    $prov = my_provider($me);
    if (!$prov || (int)$r['provider_id'] !== (int)$prov['id']) {
        render_error(403, 'Not allowed', "That booking isn't for your business.");
    }
}

// --- POST actions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_GET['action'] ?? '';

    if ($action === 'cancel') {
        // Flask: cancel_request — tourist cancels a pending request.
        if ($me['role'] !== 'tourist') {
            render_error(403, 'Not allowed', 'Only tourist accounts can cancel requests.');
        }
        if ((int)$r['tourist_id'] !== (int)$me['id']) {
            render_error(404, 'Page not found', 'That booking does not exist.');
        }
        if ($r['status'] !== 'pending') {
            flash('Only pending requests can be cancelled.', 'err');
        } else {
            q("UPDATE requests SET status = 'cancelled' WHERE id = ?", [$rid]);
            log_activity($me['name'], 'booking_cancelled',
                "Cancelled request #{$rid} (" . $r['business_name'] . ')');
            flash('Booking request cancelled.', 'ok');
        }
        redirect('my-requests.php');
    }

    if ($action === 'message') {
        // Flask: booking_message (FR-06) — tourist or provider posts.
        if ($me['role'] === 'admin') {
            render_error(403, 'Not allowed', 'Admins can read this thread but cannot post.');
        }
        $body = clean($_POST['body'] ?? '', 500);
        if (mb_strlen($body) < 1) {
            flash('Please write a message.', 'err');
            redirect(url('booking.php', ['id' => $rid]));
        }
        q('INSERT INTO request_messages(request_id, sender_id, sender_role, body, created_at)'
          . ' VALUES(?, ?, ?, ?, ?)',
          [$rid, (int)$me['id'], $me['role'], $body, now_str()]);
        log_activity($me['name'], 'booking_message', "Message on request #{$rid}");
        flash('Message sent.', 'ok');
        redirect(url('booking.php', ['id' => $rid]));
    }

    render_error(400, 'Bad request', 'Unknown action.');
}

// --- GET: thread + who may post ---
$msgs = q_all(
    'SELECT m.*, u.name AS sender FROM request_messages m'
    . ' JOIN users u ON u.id = m.sender_id WHERE m.request_id = ? ORDER BY m.id', [$rid]);
$can_message = in_array($r['status'], ['pending', 'accepted'], true)
    && in_array($me['role'], ['tourist', 'provider'], true);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/booking_detail.php';
require __DIR__ . '/includes/footer.php';
