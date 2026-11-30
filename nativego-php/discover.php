<?php
// Discover / search providers (Flask: discover).
require __DIR__ . '/config.php';

$q = clean($_GET['q'] ?? '', 80);
$cat = clean($_GET['category'] ?? '', 60);
$loc = clean($_GET['location'] ?? '', 60);
$sort = $_GET['sort'] ?? 'rating';
$avail_only = ($_GET['available'] ?? '') === '1';

$cats = array_column(q_all('SELECT DISTINCT category FROM providers ORDER BY category'), 'category');
$locs = array_column(q_all('SELECT DISTINCT location FROM providers WHERE verified = 1 ORDER BY location'), 'location');

$sql = 'SELECT p.*, (SELECT AVG(rating) FROM reviews r WHERE r.provider_id = p.id) AS avg_r,'
    . ' (SELECT COUNT(*) FROM reviews r WHERE r.provider_id = p.id) AS n_r'
    . ' FROM providers p WHERE p.verified = 1';
$args = [];
if ($q !== '') {
    $sql .= ' AND (p.business_name LIKE ? OR p.location LIKE ? OR p.description LIKE ?)';
    $args[] = "%{$q}%"; $args[] = "%{$q}%"; $args[] = "%{$q}%";
}
if ($cat !== '') { $sql .= ' AND p.category = ?'; $args[] = $cat; }
if ($loc !== '') { $sql .= ' AND p.location = ?'; $args[] = $loc; }
if ($avail_only) { $sql .= ' AND p.available = 1'; }
$order = [
    'price_asc' => 'p.price_per_day ASC',
    'price_desc' => 'p.price_per_day DESC',
    'name' => 'p.business_name ASC',
][$sort] ?? 'avg_r DESC, n_r DESC';
$providers = q_all($sql . ' ORDER BY ' . $order, $args);

$favs = [];
$me = current_user();
if ($me) {
    $favs = array_column(q_all('SELECT provider_id FROM favorites WHERE user_id = ?', [(int)$me['id']]), 'provider_id');
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/discover.php';
require __DIR__ . '/includes/footer.php';
