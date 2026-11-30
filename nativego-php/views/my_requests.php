<?php $page_title = 'My bookings'; ?>

<div class="wrap">
<h2>My bookings</h2>
<?php $loop_count = jinja_len($rows); if (!empty($rows)): foreach ($rows as $loop_index0 => $r): ?>
<div class="row"><div>
  <a class="card-link" href="<?= e('booking.php?' . 'id=' . urlencode($r['id'])) ?>"><b><?= e($r['business_name']) ?></b></a> <span class="muted">· <?= e($r['location']) ?></span><br>
  <span class="muted"><?= e($r['date']) ?> · <?= e($r['guests']) ?> guest(s) · KES <?= e(number_format(($r['price_per_day'] * $r['guests']))) ?><?php if ($r['notes']): ?> · “<?= e($r['notes']) ?>”<?php endif; ?></span>
</div>
<div class="inline">
  <a class="btn sm ghost" href="<?= e('booking.php?' . 'id=' . urlencode($r['id'])) ?>">Details</a>
  <?php if ($r['msg_n']): ?><a class="muted" href="<?= e('booking.php?' . 'id=' . urlencode($r['id'])) ?>">💬 <?= e($r['msg_n']) ?> message<?= e((($r['msg_n'] != 1) ? 's' : '')) ?></a><?php endif; ?>
  <span class="pill <?= e($r['status']) ?>"><?= e($r['status']) ?></span>
  <?php if (($r['status'] == 'pending')): ?>
  <form method="post" action="<?= e('my-requests.php?' . 'action=cancel' . '&' . 'id=' . urlencode($r['id'])) ?>" onsubmit="return confirm('Cancel this request?')">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <button class="btn sm ghost" type="submit">Cancel</button>
  </form>
  <?php endif; ?>
</div></div>
<?php endforeach; else: ?><p class="muted">No bookings yet — <a href="<?= e('index.php') ?>">find a provider</a>.</p><?php endif; ?>
</div>
