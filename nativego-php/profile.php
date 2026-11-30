<?php
// My profile (Flask: profile).
require __DIR__ . '/config.php';
$me = require_login();

if ($me['role'] === 'tourist') {
    $bookings = q_all(
        'SELECT r.*, p.business_name FROM requests r'
        . ' JOIN providers p ON p.id = r.provider_id'
        . ' WHERE r.tourist_id = ? ORDER BY r.id DESC LIMIT 10', [(int)$me['id']]);
    $fav_n = (int)q_val('SELECT COUNT(*) FROM favorites WHERE user_id = ?', [(int)$me['id']]);
    $extra = null;
} else {
    $bookings = [];
    $fav_n = 0;
    $extra = q_one('SELECT * FROM providers WHERE user_id = ?', [(int)$me['id']]);
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/profile.php';
require __DIR__ . '/includes/footer.php';
