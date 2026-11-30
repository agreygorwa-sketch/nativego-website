<?php $page_title = 'Discover providers'; ?>

<div class="wrap">
<div class="page-head reveal visible">
  <h1>Discover providers</h1>
  <p>Every listing below is from a verified local expert.</p>
</div>
<section class="hero reveal visible">
  <form class="search" method="get" action="<?= e('discover.php') ?>">
    <input name="q" placeholder="Try 'Mara', 'diving', 'Nairobi'…" value="<?= e($q) ?>">
    <select name="category"><option value="">All categories</option>
      <?php $loop_count = jinja_len($cats); if (!empty($cats)): foreach ($cats as $loop_index0 => $c): ?><option value="<?= e($c) ?>" <?php if (($c == $cat)): ?>selected<?php endif; ?>><?= e($c) ?></option><?php endforeach; endif; ?>
    </select>
    <select name="location"><option value="">All locations</option>
      <?php $loop_count = jinja_len($locs); if (!empty($locs)): foreach ($locs as $loop_index0 => $l): ?><option value="<?= e($l) ?>" <?php if (($l == $loc)): ?>selected<?php endif; ?>><?= e($l) ?></option><?php endforeach; endif; ?>
    </select>
    <select name="sort">
      <option value="rating" <?php if (($sort == 'rating')): ?>selected<?php endif; ?>>Top rated</option>
      <option value="price_asc" <?php if (($sort == 'price_asc')): ?>selected<?php endif; ?>>Price: low → high</option>
      <option value="price_desc" <?php if (($sort == 'price_desc')): ?>selected<?php endif; ?>>Price: high → low</option>
      <option value="name" <?php if (($sort == 'name')): ?>selected<?php endif; ?>>Name A–Z</option>
    </select>
    <label class="inline"><input type="checkbox" name="available" value="1" <?php if ($avail_only): ?>checked<?php endif; ?>> Available now only</label>
    <button class="btn" type="submit">Search</button>
  </form>
</section>
<div class="grid">
<?php $imgs = ['Mara Savannah Safaris' => 'mara.jpg', 'Nairobi by Foot' => 'nairobi.jpg', 'Lamu Dhow Adventures' => 'lamu.jpg', 'Mt Kenya Treks' => 'mt-kenya.jpg', 'Maasai Culture Experience' => 'maasai.jpg', 'Amboseli Photo Walks' => 'amboseli.jpg']; ?>
<?php $loop_count = jinja_len($providers); if (!empty($providers)): foreach ($providers as $loop_index0 => $p): ?>
<div class="card">
  <?php if (jinja_in($p['business_name'], $imgs)): ?><img class="card-img" src="<?= e('static/' . 'images/' . $imgs[$p['business_name']]) ?>" alt="<?= e($p['business_name']) ?>"><?php endif; ?>
  <div class="card-top"><span class="badge">✓ Verified</span><span class="cat"><?= e($p['category']) ?></span></div>
  <a class="card-link" href="<?= e('provider.php?' . 'id=' . urlencode($p['id'])) ?>"><h3><?= e($p['business_name']) ?></h3></a>
  <p class="loc">📍 <?= e($p['location']) ?></p>
  <?php if ($p['available']): ?><p class="muted">✓ Available</p><?php else: ?><p class="muted">Currently unavailable</p><?php endif; ?>
  <?php if ($p['avg_r']): ?><p class="stars">★ <?= e(sprintf("%.1f", $p['avg_r'])) ?> <span class="muted">(<?= e($p['n_r']) ?>)</span></p>
  <?php else: ?><p class="muted">No reviews yet</p><?php endif; ?>
  <p class="desc"><?= e(mb_substr($p['description'], 0, 90)) ?>…</p>
  <div class="card-foot">
    <p class="price">KES <?= e(number_format($p['price_per_day'])) ?> <span>/ day</span></p>
    <?php if (($me && ($me['role'] == 'tourist'))): ?>
    <form method="post" action="<?= e('provider.php?' . 'action=favorite' . '&' . 'id=' . urlencode($p['id'])) ?>">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="heart <?php if (jinja_in($p['id'], $favs)): ?>on<?php endif; ?>" title="Save to favorites">♥</button>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; else: ?>
<p>No providers match. Try a different search.</p>
<?php endif; ?>
</div>
</div>
