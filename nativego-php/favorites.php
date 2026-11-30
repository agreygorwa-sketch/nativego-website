<?php
// My favorites (Flask: favorites_page).
require __DIR__ . '/config.php';
$me = require_login();

$providers = q_all(
    'SELECT p.*, (SELECT AVG(rating) FROM reviews r WHERE r.provider_id = p.id) AS avg_r'
    . ' FROM providers p JOIN favorites f ON f.provider_id = p.id'
    . ' WHERE f.user_id = ? ORDER BY p.business_name', [(int)$me['id']]);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/favorites.php';
require __DIR__ . '/includes/footer.php';
