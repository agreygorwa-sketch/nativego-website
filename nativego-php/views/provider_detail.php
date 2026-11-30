<?php $page_title = ($p['business_name']); ?>

<div class="wrap">
<div class="detail">
  <div class="card-top"><span class="badge">✓ Verified provider</span><span class="cat"><?= e($p['category']) ?></span></div>
  <h2><?= e($p['business_name']) ?></h2>
  <p class="loc">📍 <?= e($p['location']) ?> · 📞 <?= e($p['phone']) ?></p>
  <p class="price big">KES <?= e(number_format($p['price_per_day'])) ?> <span>/ day</span></p>
  <p><?= e($p['description']) ?></p>
  <?php if ($avg): ?><p class="stars big">★ <?= e(sprintf("%.1f", $avg)) ?> <span class="muted">(<?= e($n) ?> review<?= e((($n != 1) ? 's' : '')) ?>)</span></p>
  <?php else: ?><p class="muted">No reviews yet — be the first!</p><?php endif; ?>
  <?php if ($avail_text): ?><p class="muted">🗓️ <?= e($avail_text) ?></p><?php endif; ?>
  <?php if (($me && ($me['role'] == 'tourist'))): ?>
  <form method="post" action="<?= e('provider.php?' . 'action=favorite' . '&' . 'id=' . urlencode($p['id'])) ?>" class="inline-form">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <button class="btn <?php if ((!$fav)): ?>ghost<?php endif; ?>" type="submit"><?php if ($fav): ?>♥ Saved<?php else: ?>♡ Save to favorites<?php endif; ?></button>
  </form>
  <?php endif; ?>
</div>
<div class="cols">
<div>
  <h3>Book this provider</h3>
  <?php if (($me && ($me['role'] == 'tourist'))): ?>
  <form method="post" action="<?= e('provider.php?' . 'action=request' . '&' . 'id=' . urlencode($p['id'])) ?>" class="form card-pad">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Date<input type="date" name="date" min="<?= e($today) ?>" required></label>
    <label>Guests<input type="number" name="guests" min="1" max="50" value="2" required></label>
    <label>Notes<textarea name="notes" rows="3" maxlength="500" placeholder="Anything they should know?"></textarea></label>
    <button class="btn" type="submit">Send booking request</button>
  </form>
  <?php elseif ($me): ?>
  <p class="muted">Only tourist accounts can book. (You are logged in as <?= e($me['role']) ?>.)</p>
  <?php else: ?>
  <p><a class="btn" href="<?= e('login.php?' . 'next=' . urlencode($_SERVER['REQUEST_URI'])) ?>">Log in to book</a></p>
  <?php endif; ?>
</div>
<div>
  <h3>Reviews</h3>
  <?php $loop_count = jinja_len($reviews); if (!empty($reviews)): foreach ($reviews as $loop_index0 => $r): ?>
  <div class="review"><b><?= e($r['name']) ?></b> · <span class="stars">★<?= e($r['rating']) ?></span> <span class="muted"><?= e($r['created_at']) ?></span><p><?= e($r['comment']) ?></p></div>
  <?php endforeach; else: ?><p class="muted">No reviews yet.</p><?php endif; ?>
  <?php if (($me && ($me['role'] == 'tourist'))): ?>
  <h4>Leave a review</h4>
  <form method="post" action="<?= e('provider.php?' . 'action=review' . '&' . 'id=' . urlencode($p['id'])) ?>" class="form card-pad">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Rating (1–5)<input type="number" name="rating" min="1" max="5" value="5" required></label>
    <label>Comment<textarea name="comment" rows="2" maxlength="1000" required></textarea></label>
    <button class="btn" type="submit">Post review</button>
  </form>
  <h4>Report this provider</h4>
  <form method="post" action="<?= e('provider.php?' . 'action=report' . '&' . 'id=' . urlencode($p['id'])) ?>" class="form card-pad">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Reason
      <select name="reason" required>
        <option value="">Choose a reason…</option>
        <?php $loop_count = jinja_len($report_reasons); if (!empty($report_reasons)): foreach ($report_reasons as $loop_index0 => $reason): ?><option value="<?= e($reason) ?>"><?= e($reason) ?></option><?php endforeach; endif; ?>
      </select>
    </label>
    <label>What happened?<textarea name="details" rows="3" maxlength="1000" required placeholder="Describe what happened…"></textarea></label>
    <button class="btn ghost" type="submit">Send report</button>
  </form>
  <p class="muted">Reports go to the NativeGo team for review.</p>
  <?php endif; ?>
</div>
</div>
</div>
