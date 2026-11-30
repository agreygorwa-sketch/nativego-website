<?php $page_title = 'Destinations'; ?>

<div class="wrap">
  <div class="page-head">
    <h1>Destinations across Kenya</h1>
    <p>From savannah to sea — pick a place, find a verified local who knows it best.</p>
  </div>
</div>
<section class="section" style="padding-top:8px">
  <div class="wrap">
    <div class="grid">
      <?php $loop_count = jinja_len($cards); if (!empty($cards)): foreach ($cards as $loop_index0 => $c): ?>
      <div class="card reveal">
        <div class="dest-emoji"><?= e($c['emoji']) ?></div>
        <h3><?= e($c['name']) ?></h3>
        <p class="desc"><?= e($c['blurb']) ?></p>
        <div class="card-foot">
          <span class="muted"><?= e($c['n']) ?> provider<?= e((($c['n'] == 1) ? '' : 's')) ?></span>
          <a class="btn sm" href="<?= e('discover.php?' . 'q=' . urlencode($c['q'])) ?>">Explore providers</a>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<section class="section tinted">
  <div class="wrap center">
    <h2 class="section-title reveal">Don't see your destination?</h2>
    <p class="section-sub reveal">New providers join every week — or tell us where you're headed.</p>
    <a class="btn reveal" href="<?= e('discover.php') ?>">Browse all providers</a>
    <a class="btn ghost reveal" href="<?= e('contact.php') ?>">Suggest a destination</a>
  </div>
</section>
