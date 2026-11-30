<?php $page_title = 'Booking #' . ($r['id']); ?>

<div class="wrap">
<div class="page-head">
  <h1>Booking #<?= e($r['id']) ?></h1>
  <p><span class="pill <?= e($r['status']) ?>"><?= e($r['status']) ?></span></p>
</div>

<div class="cols">
  <div>
    <div class="detail" style="margin-top:0">
      <h3>Trip details</h3>
      <p><b><?= e($r['business_name']) ?></b> <span class="muted">· <?= e($r['location']) ?></span></p>
      <p>📅 <b><?= e($r['date']) ?></b><br>
         👥 <?= e($r['guests']) ?> guest(s)<br>
         💰 KES <?= e(number_format(($r['price_per_day'] * $r['guests']))) ?> total <span class="muted">(KES <?= e(number_format($r['price_per_day'])) ?>/day)</span></p>
      <?php if ($r['notes']): ?><p>📝 “<?= e($r['notes']) ?>”</p><?php endif; ?>
      <p class="muted">Requested <?= e($r['created_at']) ?> by <?= e($r['tourist']) ?></p>
      <p><a class="btn sm ghost" href="<?= e('provider.php?' . 'id=' . urlencode($r['provider_id'])) ?>">View provider profile →</a></p>
      <?php if ((($me['role'] == 'tourist') && (($r['status'] == 'pending') && ($r['tourist_id'] == $me['id'])))): ?>
      <form method="post" action="<?= e('booking.php?' . 'action=cancel' . '&' . 'id=' . urlencode($r['id'])) ?>" onsubmit="return confirm('Cancel this booking request?')">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <button class="btn danger" type="submit">Cancel request</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
  <div>
    <div class="card-pad">
      <h3>Provider contact</h3>
      <p><b><?= e($r['business_name']) ?></b><br><span class="muted"><?= e($r['location']) ?></span></p>
      <p>📞 <?= e($r['phone']) ?></p>
    </div>
    <h3 style="margin-top:22px">Status timeline</h3>
    <ul class="timeline">
      <?php $stages = [['pending', 'Request sent'], ['accepted', 'Accepted by provider'], ['completed', 'Experience completed']]; ?>
      <?php $order = ['pending' => 0, 'accepted' => 1, 'completed' => 2, 'declined' => -1, 'cancelled' => -1]; ?>
      <?php $loop_count = jinja_len($stages); if (!empty($stages)): foreach ($stages as $loop_index0 => $__t): list($key, $label) = $__t; ?>
      <li class="tl-item <?php if (((isset($order[$r['status']])) && ($order[$r['status']] >= $loop_index0))): ?>done<?php endif; ?> <?php if (((((($r['status'] == 'pending') && ($key == 'pending'))) ?? null) ?: (($r['status'] == $key)))): ?>now<?php endif; ?>">
        <span class="tl-dot"></span><b><?= e($label) ?></b>
        <?php if (($r['status'] == $key)): ?><span class="muted">current status</span><?php endif; ?>
      </li>
      <?php endforeach; endif; ?>
      <?php if (jinja_in($r['status'], ['declined', 'cancelled'])): ?>
      <li class="tl-item now"><span class="tl-dot" style="background:var(--err)"></span><b><?= e(ucfirst(strtolower($r['status']))) ?></b><span class="muted">this booking is closed</span></li>
      <?php endif; ?>
    </ul>
  </div>
</div>
<p><a href="<?= e((($me['role'] == 'tourist') ? 'my-requests.php' : ((($me['role'] == 'provider') ? 'dashboard.php' : 'admin/bookings.php')))) ?>">← Back to bookings</a></p>

<div class="detail" style="margin-top:22px">
  <h3>Messages about this booking</h3>
  <?php $loop_count = jinja_len($msgs); if (!empty($msgs)): foreach ($msgs as $loop_index0 => $m): ?>
  <div class="review"><b><?= e($m['sender']) ?></b> <span class="muted">· <?= e($m['sender_role']) ?> · <?= e($m['created_at']) ?></span><p><?= e($m['body']) ?></p></div>
  <?php endforeach; else: ?><p class="muted">No messages yet — sort out the details here.</p><?php endif; ?>
  <?php if ($can_message): ?>
  <form method="post" action="<?= e('booking.php?' . 'action=message' . '&' . 'id=' . urlencode($r['id'])) ?>" class="form card-pad">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Message<textarea name="body" rows="3" maxlength="500" required placeholder="Write to <?= e((($me['role'] == 'tourist') ? 'the provider' : 'the tourist')) ?>…"></textarea></label>
    <button class="btn" type="submit">Send message</button>
  </form>
  <?php elseif (($me['role'] == 'admin')): ?>
  <p class="muted">Admins can read this thread but cannot post.</p>
  <?php endif; ?>
</div>
</div>
