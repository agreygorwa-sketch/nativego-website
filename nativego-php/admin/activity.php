<?php
// Admin activity log (Flask: admin_activity) — filter + paginate (50/page).
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'activity';

$action = clean($_GET['action'] ?? '', 60);
$q = clean($_GET['q'] ?? '', 80);
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 50;

$actions = array_column(
    q_all('SELECT DISTINCT action FROM activity_log ORDER BY action'), 'action');

$sql = 'SELECT * FROM activity_log WHERE 1 = 1';
$args = [];
if ($action !== '') { $sql .= ' AND action = ?'; $args[] = $action; }
if ($q !== '') {
    $sql .= ' AND (actor LIKE ? OR detail LIKE ?)';
    $args[] = "%{$q}%"; $args[] = "%{$q}%";
}
$total = (int)q_val('SELECT COUNT(*) FROM (' . $sql . ') t', $args);
$pages = max(1, (int)ceil($total / $per));
if ($page > $pages) $page = $pages;
$offset = ($page - 1) * $per;
$rows = q_all($sql . " ORDER BY id DESC LIMIT {$per} OFFSET {$offset}", $args);

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/activity.php';
require __DIR__ . '/../includes/admin_footer.php';
