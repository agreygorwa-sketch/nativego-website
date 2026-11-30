<?php $page_title = 'Overview'; ?>

<h2>Overview</h2>
<div class="stats">
  <div class="stat"><b><?= e($stats['users']) ?></b><span>users</span></div>
  <div class="stat"><b><?= e($stats['providers']) ?></b><span>providers</span></div>
  <div class="stat warn"><b><?= e($stats['pending_verif']) ?></b><span>pending verifications</span></div>
  <div class="stat"><b><?= e($stats['bookings']) ?></b><span>bookings</span></div>
  <div class="stat"><b><?= e($stats['reviews']) ?></b><span>reviews</span></div>
  <div class="stat warn"><b><?= e($stats['open_reports']) ?></b><span>open reports</span></div>
  <div class="stat gold"><b>KES <?= e(number_format($stats['revenue'])) ?></b><span>platform revenue (10%)</span></div>
</div>
<div class="cols">
<div class="panel">
  <h3>Bookings — last 6 months</h3>
  <svg viewBox="0 0 360 190" class="chart" role="img" aria-label="Bookings per month">
    <?php for ($i = 0; $i < (6); $i++): ?>
    <?php $v = $values[$i]; ?><?php $h = ($maxv ? (($v / ($maxv * 120))) : 0); ?>
    <?php $x = (20 + ($i * 55)); ?>
    <rect x="<?= e($x) ?>" y="<?= e((150 - $h)) ?>" width="36" height="<?= e($h) ?>" rx="5" class="bar"/>
    <text x="<?= e(($x + 18)) ?>" y="<?= e((145 - $h)) ?>" text-anchor="middle" class="bar-val"><?= e($v) ?></text>
    <text x="<?= e(($x + 18)) ?>" y="168" text-anchor="middle" class="bar-lab"><?= e($labels[$i]) ?></text>
    <?php endfor; ?>
    <line x1="10" y1="150" x2="350" y2="150" class="axis"/>
  </svg>
</div>
<div class="panel">
  <h3>Recent activity</h3>
  <?php $loop_count = jinja_len($activity); if (!empty($activity)): foreach ($activity as $loop_index0 => $a): ?>
  <div class="activity"><span class="act-tag"><?= e(str_replace('_', ' ', $a['action'])) ?></span>
    <b><?= e($a['actor']) ?></b> <span class="muted"><?= e($a['detail']) ?></span>
    <span class="muted right"><?= e($a['created_at']) ?></span></div>
  <?php endforeach; else: ?><p class="muted">No activity yet.</p><?php endif; ?>
  <p><a href="<?= e('activity.php') ?>">View full activity log →</a></p>
</div>
</div>
