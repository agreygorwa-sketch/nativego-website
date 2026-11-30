<?php
// Home page (Flask: index). Marketing landing page.
require __DIR__ . '/config.php';

$prov_n = (int)q_val('SELECT COUNT(*) FROM providers WHERE verified = 1');
$book_n = (int)q_val('SELECT COUNT(*) FROM requests');
$avg = q_val('SELECT AVG(rating) FROM reviews');
$avg = $avg !== null ? (float)$avg : null;
$featured = q_all(
    'SELECT p.*, (SELECT AVG(rating) FROM reviews r WHERE r.provider_id = p.id) AS avg_r,'
    . ' (SELECT COUNT(*) FROM reviews r WHERE r.provider_id = p.id) AS n_r'
    . ' FROM providers p WHERE p.verified = 1'
    . ' ORDER BY avg_r DESC, n_r DESC LIMIT 4');
$testimonials = q_all(
    'SELECT r.*, u.name AS tourist, p.business_name FROM reviews r'
    . ' JOIN users u ON u.id = r.tourist_id'
    . ' JOIN providers p ON p.id = r.provider_id'
    . ' ORDER BY r.id DESC LIMIT 3');
$cats = array_column(q_all('SELECT DISTINCT category FROM providers ORDER BY category'), 'category');
$cat_emoji = CAT_EMOJI;
$me = current_user();

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/index.php';
require __DIR__ . '/includes/footer.php';
