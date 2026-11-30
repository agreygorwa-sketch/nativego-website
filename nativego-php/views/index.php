<?php $page_title = 'Explore Kenya with local experts'; ?>


<!-- HERO -->
<section class="hero-landing">
  <div class="blob b1"></div><div class="blob b2"></div>
  <div class="wrap">
    <span class="hero-kicker">🇰🇪 Kenya's local tourism marketplace</span>
    <h1>Explore Kenya with local experts</h1>
    <p class="lede">Book verified safari guides, dhow captains, dive instructors and cultural hosts — directly, with no middlemen and no inflated prices.</p>
    <form class="hero-search" method="get" action="<?= e('discover.php') ?>">
      <input name="q" placeholder="Try 'Mara', 'diving', 'Nairobi'…">
      <select name="category"><option value="">All categories</option>
        <?php $loop_count = jinja_len($cats); if (!empty($cats)): foreach ($cats as $loop_index0 => $c): ?><option value="<?= e($c) ?>"><?= e($c) ?></option><?php endforeach; endif; ?>
      </select>
      <button class="btn" type="submit">Search</button>
    </form>
    <div class="hero-ctas">
      <a class="btn light big" href="<?= e('discover.php') ?>">Browse providers</a>
      <a class="btn ghost big" style="border-color:rgba(255,255,255,.5);color:#fff" href="<?= e('signup.php') ?>">Become a provider</a>
    </div>
    <p class="hero-note">✓ Every provider is identity-verified by our team before going live</p>
  </div>
</section>

<!-- STATS -->
<div class="wrap">
  <div class="stats-strip reveal">
    <div class="stat-cell"><div class="stat-num"><?= e($prov_n) ?></div><div class="stat-lbl">Verified providers</div></div>
    <div class="stat-cell"><div class="stat-num"><?= e($book_n) ?></div><div class="stat-lbl">Bookings made</div></div>
    <div class="stat-cell"><div class="stat-num"><?php if ($avg): ?><?= e(sprintf("%.1f", $avg)) ?><span class="gold"> ★</span><?php else: ?>—<?php endif; ?></div><div class="stat-lbl">Average rating</div></div>
    <div class="stat-cell"><div class="stat-num"><?= e(jinja_len($cats)) ?></div><div class="stat-lbl">Experience categories</div></div>
  </div>
</div>

<!-- HOW IT WORKS -->
<section class="section" id="how">
  <div class="wrap">
    <h2 class="section-title reveal">How it works</h2>
    <p class="section-sub reveal">From search to sunset in three simple steps.</p>
    <div class="steps">
      <div class="step reveal"><span class="emoji">🔍</span><div class="step-num">1</div><h3>Discover</h3><p>Search verified local providers by place, category or vibe. Read real reviews from fellow travellers.</p></div>
      <div class="step reveal d1"><span class="emoji">📩</span><div class="step-num">2</div><h3>Book</h3><p>Send a booking request in seconds. Your provider confirms, and you sort the details directly.</p></div>
      <div class="step reveal d2"><span class="emoji">🌅</span><div class="step-num">3</div><h3>Experience</h3><p>Meet your local expert and experience Kenya like an insider — then leave a review.</p></div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section tinted">
  <div class="wrap">
    <h2 class="section-title reveal">What are you into?</h2>
    <p class="section-sub reveal">Pick a flavour of adventure.</p>
    <div class="cat-grid">
      <?php $loop_count = jinja_len($cats); if (!empty($cats)): foreach ($cats as $loop_index0 => $c): ?>
      <a class="cat-tile reveal" href="<?= e('discover.php?' . 'category=' . urlencode($c)) ?>">
        <span class="emoji"><?= e(($cat_emoji[$c] ?? '🧭')) ?></span><b><?= e($c) ?></b>
      </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- FEATURED -->
<section class="section">
  <div class="wrap">
    <h2 class="section-title reveal">Top-rated providers</h2>
    <p class="section-sub reveal">Loved by travellers, verified by us.</p>
    <div class="grid">
      <?php $imgs = ['Mara Savannah Safaris' => 'mara.jpg', 'Nairobi by Foot' => 'nairobi.jpg', 'Lamu Dhow Adventures' => 'lamu.jpg', 'Mt Kenya Treks' => 'mt-kenya.jpg', 'Maasai Culture Experience' => 'maasai.jpg', 'Amboseli Photo Walks' => 'amboseli.jpg']; ?>
      <?php $loop_count = jinja_len($featured); if (!empty($featured)): foreach ($featured as $loop_index0 => $p): ?>
      <div class="card reveal">
        <?php if (jinja_in($p['business_name'], $imgs)): ?><img class="card-img" src="<?= e('static/' . 'images/' . $imgs[$p['business_name']]) ?>" alt="<?= e($p['business_name']) ?>"><?php endif; ?>
        <div class="card-top"><span class="badge">✓ Verified</span><span class="cat"><?= e($p['category']) ?></span></div>
        <a class="card-link" href="<?= e('provider.php?' . 'id=' . urlencode($p['id'])) ?>"><h3><?= e($p['business_name']) ?></h3></a>
        <p class="loc">📍 <?= e($p['location']) ?></p>
        <?php if ($p['avg_r']): ?><p class="stars">★ <?= e(sprintf("%.1f", $p['avg_r'])) ?> <span class="muted">(<?= e($p['n_r']) ?> review<?= e((($p['n_r'] != 1) ? 's' : '')) ?>)</span></p><?php endif; ?>
        <p class="desc"><?= e(mb_substr($p['description'], 0, 95)) ?>…</p>
        <div class="card-foot">
          <p class="price">KES <?= e(number_format($p['price_per_day'])) ?> <span>/ day</span></p>
          <a class="btn sm" href="<?= e('provider.php?' . 'id=' . urlencode($p['id'])) ?>">View</a>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>
    <p class="center"><a class="btn ghost" href="<?= e('discover.php') ?>">See all providers →</a></p>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section tinted">
  <div class="wrap">
    <h2 class="section-title reveal">Travellers love NativeGo</h2>
    <p class="section-sub reveal">Real reviews from real trips.</p>
    <div class="testis">
      <?php $loop_count = jinja_len($testimonials); if (!empty($testimonials)): foreach ($testimonials as $loop_index0 => $t): ?>
      <div class="testi reveal">
        <div class="tour">“</div>
        <p><?= e($t['comment']) ?></p>
        <div class="stars"><?php for ($i = 0; $i < ($t['rating']); $i++): ?>★<?php endfor; ?><?php for ($i = 0; $i < ((5 - $t['rating'])); $i++): ?><span class="muted">★</span><?php endfor; ?></div>
        <div class="who"><b><?= e($t['tourist']) ?></b><br><span class="muted">booked <?= e($t['business_name']) ?></span></div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- PROVIDER CTA -->
<section class="section">
  <div class="wrap">
    <div class="cta-banner reveal">
      <div class="blob b3"></div>
      <h2>Earn with your expertise</h2>
      <p>Are you a guide, captain, instructor or host? List your services on NativeGo and reach travellers looking for exactly what you offer. Free to join — you keep what you earn.</p>
      <a class="btn light big" href="<?= e('signup.php') ?>">Become a provider</a>
    </div>
  </div>
</section>
