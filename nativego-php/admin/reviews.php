<?php
// Admin review moderation (Flask: admin_reviews) — delete a review.
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'reviews';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'delete') {
    csrf_check();
    $rid = (int)($_GET['id'] ?? 0);
    $r = q_one('SELECT * FROM reviews WHERE id = ?', [$rid]);
    if (!$r) render_error(404, 'Page not found', 'That review does not exist.');
    q('DELETE FROM reviews WHERE id = ?', [$rid]);
    log_activity($me['name'], 'review_deleted',
        "Review #{$rid} (provider #{$r['provider_id']}, ★{$r['rating']})");
    flash('Review deleted.', 'ok');
    redirect('reviews.php');
}

$reviews = q_all(
    'SELECT r.*, u.name AS tourist, p.business_name FROM reviews r'
    . ' JOIN users u ON u.id = r.tourist_id'
    . ' JOIN providers p ON p.id = r.provider_id ORDER BY r.id DESC');

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/reviews.php';
require __DIR__ . '/../includes/admin_footer.php';
