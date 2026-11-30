<?php
// Provider detail (Flask: provider_detail) plus its POST actions:
// favorite toggle, booking request, review, report.
require __DIR__ . '/config.php';

$pid = (int)($_GET['id'] ?? 0);
$p = q_one('SELECT * FROM providers WHERE id = ?', [$pid]);
$me = current_user();
if (!$p || !$p['verified']) {
    if (!($me && $me['role'] === 'admin')) {
        render_error(404, 'Page not found',
            "The page you are looking for doesn't exist or was moved. Check the address, or head back to the home page.");
    }
}

// --- POST actions (dispatched on ?action=) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_GET['action'] ?? '';
    $me = require_login();

    if ($action === 'favorite') {
        // Flask: favorite — tourist toggles a favourite.
        if ($me['role'] !== 'tourist') { render_error(403, 'Not allowed', 'Only tourist accounts can save favorites.'); }
        if (!q_one('SELECT id FROM providers WHERE id = ? AND verified = 1', [$pid])) {
            render_error(404, 'Page not found', 'That provider does not exist.');
        }
        $exists = q_one('SELECT 1 FROM favorites WHERE user_id = ? AND provider_id = ?',
                        [(int)$me['id'], $pid]);
        if ($exists) {
            q('DELETE FROM favorites WHERE user_id = ? AND provider_id = ?', [(int)$me['id'], $pid]);
        } else {
            q('INSERT INTO favorites(user_id, provider_id) VALUES(?, ?)', [(int)$me['id'], $pid]);
        }
        $ref = $_SERVER['HTTP_REFERER'] ?? '';
        $host = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
            . '://' . ($_SERVER['HTTP_HOST'] ?? '');
        if ($ref === '' || !str_starts_with($ref, $host)) {
            $ref = url('provider.php', ['id' => $pid]);
        }
        redirect($ref);
    }

    if ($action === 'request') {
        // Flask: make_request — tourist sends a booking request.
        if ($me['role'] !== 'tourist') { render_error(403, 'Not allowed', 'Only tourist accounts can book.'); }
        $p2 = q_one('SELECT * FROM providers WHERE id = ? AND verified = 1', [$pid]);
        if (!$p2) render_error(404, 'Page not found', 'That provider does not exist.');
        $date = clean($_POST['date'] ?? '', 10);
        $guests = (int)($_POST['guests'] ?? 1);
        $notes = clean($_POST['notes'] ?? '', 500);
        $day = DateTime::createFromFormat('Y-m-d', $date);
        $valid = $day && $day->format('Y-m-d') === $date;
        if (!$valid || $date < today_str()) {
            flash('Please pick a valid date (today or later).', 'err');
            redirect(url('provider.php', ['id' => $pid]));
        }
        if ($guests < 1 || $guests > 50) {
            flash('Guests must be between 1 and 50.', 'err');
            redirect(url('provider.php', ['id' => $pid]));
        }
        q('INSERT INTO requests(tourist_id, provider_id, date, guests, notes, status, created_at)'
          . " VALUES(?, ?, ?, ?, ?, 'pending', ?)",
          [(int)$me['id'], $pid, $date, $guests, $notes, now_str()]);
        log_activity($me['name'], 'booking_request',
            "Requested {$p2['business_name']} on {$date} ({$guests} guests)");
        flash('Request sent! The provider will confirm shortly.', 'ok');
        redirect('my-requests.php');
    }

    if ($action === 'review') {
        // Flask: add_review — tourist reviews a provider.
        if ($me['role'] !== 'tourist') { render_error(403, 'Not allowed', 'Only tourist accounts can review.'); }
        if (!q_one('SELECT id FROM providers WHERE id = ? AND verified = 1', [$pid])) {
            render_error(404, 'Page not found', 'That provider does not exist.');
        }
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = clean($_POST['comment'] ?? '', 1000);
        if ($rating < 1 || $rating > 5) {
            flash('Rating must be between 1 and 5.', 'err');
        } elseif (mb_strlen($comment) < 3) {
            flash('Please write a short comment.', 'err');
        } else {
            q('INSERT INTO reviews(provider_id, tourist_id, rating, comment, created_at) VALUES(?, ?, ?, ?, ?)',
              [$pid, (int)$me['id'], $rating, $comment, today_str()]);
            log_activity($me['name'], 'review', "Reviewed provider #{$pid} ★{$rating}");
            flash('Asante for the review!', 'ok');
        }
        redirect(url('provider.php', ['id' => $pid]));
    }

    if ($action === 'report') {
        // Flask: report_provider (FR-08) — tourist reports a provider.
        if ($me['role'] !== 'tourist') { render_error(403, 'Not allowed', 'Only tourist accounts can report.'); }
        if (!$p) render_error(404, 'Page not found', 'That provider does not exist.');
        $reason = $_POST['reason'] ?? '';
        $details = clean($_POST['details'] ?? '', 1000);
        if (!in_array($reason, REPORT_REASONS, true) || mb_strlen($details) < 3) {
            flash('Please choose a reason and describe what happened (3+ characters).', 'err');
            redirect(url('provider.php', ['id' => $pid]));
        }
        q("INSERT INTO reports(reporter_id, provider_id, reason, details, status, action, created_at)"
          . " VALUES(?, ?, ?, ?, 'open', '', ?)",
          [(int)$me['id'], $pid, $reason, $details, now_str()]);
        log_activity($me['name'], 'report', "Reported {$p['business_name']}: {$reason}");
        flash('Report received — our team will review it. Thank you.', 'ok');
        redirect(url('provider.php', ['id' => $pid]));
    }

    render_error(400, 'Bad request', 'Unknown action.');
}

// --- GET: provider detail page ---
$reviews = q_all(
    'SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.tourist_id'
    . ' WHERE r.provider_id = ? ORDER BY r.id DESC', [$pid]);
[$avg, $n] = provider_avg($pid);
$fav = false;
if ($me) {
    $fav = q_one('SELECT 1 FROM favorites WHERE user_id = ? AND provider_id = ?',
                 [(int)$me['id'], $pid]) !== null;
}
$avail_text = availability_text($p);
$report_reasons = REPORT_REASONS;
$today = today_str();

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/provider_detail.php';
require __DIR__ . '/includes/footer.php';
