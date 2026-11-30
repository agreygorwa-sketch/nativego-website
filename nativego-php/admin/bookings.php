<?php
// Admin bookings (Flask: admin_bookings) — filter by status.
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'bookings';

$status = $_GET['status'] ?? 'all';
if (!in_array($status, ['all', 'pending', 'accepted', 'completed', 'declined', 'cancelled'], true)) {
    $status = 'all';
}
if ($status === 'all') {
    $rows = q_all(
        'SELECT r.*, u.name AS tourist, p.business_name, p.price_per_day FROM requests r'
        . ' JOIN users u ON u.id = r.tourist_id'
        . ' JOIN providers p ON p.id = r.provider_id ORDER BY r.id DESC');
} else {
    $rows = q_all(
        'SELECT r.*, u.name AS tourist, p.business_name, p.price_per_day FROM requests r'
        . ' JOIN users u ON u.id = r.tourist_id'
        . ' JOIN providers p ON p.id = r.provider_id WHERE r.status = ? ORDER BY r.id DESC',
        [$status]);
}

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/bookings.php';
require __DIR__ . '/../includes/admin_footer.php';
