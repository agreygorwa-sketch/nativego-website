<?php
// Admin overview (Flask: admin_overview).
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'overview';

$stats = [
    'users' => (int)q_val('SELECT COUNT(*) FROM users'),
    'providers' => (int)q_val('SELECT COUNT(*) FROM providers'),
    'pending_verif' => (int)q_val('SELECT COUNT(*) FROM providers WHERE verified = 0'),
    'bookings' => (int)q_val('SELECT COUNT(*) FROM requests'),
    'reviews' => (int)q_val('SELECT COUNT(*) FROM reviews'),
    'open_reports' => (int)q_val("SELECT COUNT(*) FROM reports WHERE status = 'open'"),
];
$gross = (int)q_val(
    "SELECT SUM(price_per_day * guests) FROM requests r"
    . ' JOIN providers p ON p.id = r.provider_id'
    . " WHERE r.status = 'completed'");
$stats['revenue'] = (int)round(($gross ?: 0) * 0.10);

// Bookings chart: last 6 months (Flask uses substr(created_at, 1, 7)).
$month_rows = q_all(
    'SELECT SUBSTRING(created_at, 1, 7) AS m, COUNT(*) AS n FROM requests GROUP BY m ORDER BY m');
$by_month = [];
foreach ($month_rows as $row) $by_month[$row['m']] = (int)$row['n'];
$labels = [];
$values = [];
for ($i = 5; $i >= 0; $i--) {
    $k = date('Y-m', strtotime("-{$i} month"));
    $labels[] = date('M', strtotime($k . '-01'));
    $values[] = $by_month[$k] ?? 0;
}
$maxv = $values ? max($values) : 0;

$activity = q_all('SELECT * FROM activity_log ORDER BY id DESC LIMIT 10');

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/overview.php';
require __DIR__ . '/../includes/admin_footer.php';
