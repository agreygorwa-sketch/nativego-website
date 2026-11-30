<?php
// Admin layout header (from templates/admin_base.html).
// Expects: $page_title, $active (which sidebar item is on).
$me = $me ?? current_user();
$badges = admin_badges();
$unread_msgs = $badges['unread_msgs'];
$open_reports = $badges['open_reports'];
$active = $active ?? '';
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title ?? 'Admin') ?> · NativeGo Admin</title>
<link rel="stylesheet" href="../static/style.css">
</head><body class="admin-body">
<aside class="sidebar">
  <a class="logo" href="../index.php">🌍 NativeGo</a>
  <p class="side-label">ADMIN</p>
  <nav class="side-nav">
    <a href="index.php" class="<?= $active === 'overview' ? 'on' : '' ?>">📊 Overview</a>
    <a href="users.php" class="<?= $active === 'users' ? 'on' : '' ?>">👥 Users</a>
    <a href="verifications.php" class="<?= $active === 'verifications' ? 'on' : '' ?>">✅ Verifications</a>
    <a href="reports.php" class="<?= $active === 'reports' ? 'on' : '' ?>">🚩 Reports<?php if ($open_reports): ?> <span class="count"><?= e($open_reports) ?></span><?php endif; ?></a>
    <a href="providers.php" class="<?= $active === 'providers' ? 'on' : '' ?>">🧭 Providers</a>
    <a href="bookings.php" class="<?= $active === 'bookings' ? 'on' : '' ?>">🧳 Bookings</a>
    <a href="reviews.php" class="<?= $active === 'reviews' ? 'on' : '' ?>">⭐ Reviews</a>
    <a href="messages.php" class="<?= $active === 'messages' ? 'on' : '' ?>">✉️ Messages<?php if ($unread_msgs): ?> <span class="count"><?= e($unread_msgs) ?></span><?php endif; ?></a>
    <a href="activity.php" class="<?= $active === 'activity' ? 'on' : '' ?>">📋 Activity log</a>
  </nav>
  <div class="side-foot">
    <a href="../index.php">← View site</a>
    <a href="../logout.php">Log out</a>
  </div>
</aside>
<main class="admin-main">
<?php foreach (get_flashes() as $f): ?>
<div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
