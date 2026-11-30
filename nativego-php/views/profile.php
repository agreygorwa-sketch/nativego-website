<?php $page_title = 'My profile'; ?>

<div class="wrap">
<h2>My profile</h2>
<div class="detail">
  <p><b><?= e($me['name']) ?></b></p>
  <p class="muted"><?= e($me['email']) ?> · <?= e(ucfirst(strtolower($me['role']))) ?> · member since <?= e($me['created_at']) ?></p>
  <?php if (($me['role'] == 'tourist')): ?>
  <p>♥ <?= e($fav_n) ?> favorite<?= e((($fav_n != 1) ? 's' : '')) ?> · 🧳 <?= e(jinja_len($bookings)) ?> bookings</p>
  <?php endif; ?>
  <?php if ($extra): ?>
  <hr>
  <p><b>Business:</b> <?= e($extra['business_name']) ?> <?php if ($extra['verified']): ?><span class="badge">✓ Verified</span><?php else: ?><span class="pill pending">pending verification</span><?php endif; ?></p>
  <p class="muted"><?= e($extra['category']) ?> · <?= e($extra['location']) ?> · KES <?= e(number_format($extra['price_per_day'])) ?>/day</p>
  <?php endif; ?>
</div>
<?php if ($bookings): ?>
<h3>Recent bookings</h3>
<?php $loop_count = jinja_len($bookings); if (!empty($bookings)): foreach ($bookings as $loop_index0 => $r): ?>
<div class="row"><div><b><?= e($r['business_name']) ?></b> <span class="muted">· <?= e($r['date']) ?></span></div><span class="pill <?= e($r['status']) ?>"><?= e($r['status']) ?></span></div>
<?php endforeach; endif; ?>
<?php endif; ?>
</div>
