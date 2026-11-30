<?php $page_title = 'My favorites'; ?>

<div class="wrap">
<h2>♥ My favorites</h2>
<div class="grid">
<?php $loop_count = jinja_len($providers); if (!empty($providers)): foreach ($providers as $loop_index0 => $p): ?>
<div class="card">
  <div class="card-top"><span class="badge">✓ Verified</span><span class="cat"><?= e($p['category']) ?></span></div>
  <a class="card-link" href="<?= e('provider.php?' . 'id=' . urlencode($p['id'])) ?>"><h3><?= e($p['business_name']) ?></h3></a>
  <p class="loc">📍 <?= e($p['location']) ?></p>
  <?php if ($p['avg_r']): ?><p class="stars">★ <?= e(sprintf("%.1f", $p['avg_r'])) ?></p><?php endif; ?>
  <div class="card-foot">
    <p class="price">KES <?= e(number_format($p['price_per_day'])) ?> <span>/ day</span></p>
    <form method="post" action="<?= e('provider.php?' . 'action=favorite' . '&' . 'id=' . urlencode($p['id'])) ?>">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="heart on" title="Remove">♥</button>
    </form>
  </div>
</div>
<?php endforeach; else: ?>
<p class="muted">Nothing saved yet. Tap ♥ on any provider to build your wishlist.</p>
<?php endif; ?>
</div>
</div>
