<?php
// Shared page header (from templates/base.html).
// Expects: $page_title (string), $me (current user array or null).
$me = $me ?? current_user();
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="NativeGo — book verified local guides, captains and hosts across Kenya.">
<title><?= e($page_title ?? 'NativeGo') ?> · NativeGo</title>
<link rel="stylesheet" href="static/style.css">
</head><body>
<header class="topbar" id="topbar"><div class="wrap bar">
  <a class="logo" href="index.php">🌍 NativeGo</a>
  <label class="nav-burger" for="nav-toggle" aria-label="Menu">☰</label>
  <input type="checkbox" class="nav-toggle" id="nav-toggle" hidden>
  <nav class="nav-links">
    <a class="nl" href="discover.php">Discover</a>
    <a class="nl" href="destinations.php">Destinations</a>
    <a class="nl" href="about.php">How it works</a>
    <a class="nl" href="for-providers.php">For providers</a>
    <a class="nl" href="guide.php">Guide</a>
    <?php if ($me): ?>
      <?php if ($me['role'] === 'tourist'): ?>
        <a class="nl" href="favorites.php">♥ Favorites</a>
        <a class="nl" href="my-requests.php">My bookings</a>
      <?php elseif ($me['role'] === 'provider'): ?>
        <a class="nl" href="dashboard.php">Dashboard</a>
      <?php elseif ($me['role'] === 'admin'): ?>
        <a class="nl" href="admin/index.php">Admin</a>
      <?php endif; ?>
      <a class="user-chip" href="profile.php"><span class="avatar"><?= e(mb_strtoupper(mb_substr($me['name'], 0, 1))) ?></span><?= e(explode(' ', $me['name'])[0]) ?></a>
      <a class="nl" href="logout.php">Log out</a>
    <?php else: ?>
      <a class="btn ghost sm" href="login.php">Log in</a>
      <a class="btn sm" href="signup.php">Sign up</a>
    <?php endif; ?>
  </nav>
</div></header>
<main>
<?php foreach (get_flashes() as $f): ?>
<div class="wrap"><div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div></div>
<?php endforeach; ?>
