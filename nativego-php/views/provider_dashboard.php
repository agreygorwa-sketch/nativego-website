<?php $page_title = 'Provider dashboard'; ?>

<div class="wrap">
<div class="dash-head">
  <div><h2><?= e($prov['business_name']) ?></h2>
  <p class="muted"><?= e($prov['location']) ?> · KES <?= e(number_format($prov['price_per_day'])) ?>/day
  <?php if ($prov['verified']): ?><span class="badge">✓ Verified</span><?php else: ?><span class="pill pending">pending verification</span><?php endif; ?></p></div>
  <a class="btn" href="<?= e('dashboard-edit.php') ?>">Edit profile</a>
</div>
<div class="stats">
  <div class="stat"><b><?= e($pending) ?></b><span>pending requests</span></div>
  <div class="stat"><b><?= e($accepted) ?></b><span>accepted</span></div>
  <div class="stat"><b><?= e($completed) ?></b><span>completed</span></div>
  <div class="stat gold"><b>KES <?= e(number_format($earnings)) ?></b><span>est. earnings</span></div>
</div>
<div class="cols">
<div class="card-pad">
  <h3>Availability</h3>
  <form method="post" action="<?= e('dashboard.php?' . 'action=availability') ?>" class="form">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label class="inline"><input type="checkbox" name="available" value="1" <?php if ($prov['available']): ?>checked<?php endif; ?>> Accepting new bookings</label>
    <p class="muted">Days available:</p>
    <p><?php $loop_count = jinja_len($days); if (!empty($days)): foreach ($days as $loop_index0 => $d): ?><label class="inline"><input type="checkbox" name="days" value="<?= e($d) ?>" <?php if (jinja_in($d, $days_set)): ?>checked<?php endif; ?>> <?= e($d) ?></label><?php endforeach; endif; ?></p>
    <label>Times / notes<input type="text" name="note" maxlength="200" value="<?= e($prov['availability_note']) ?>" placeholder="e.g. 8am–6pm EAT, closed on public holidays"></label>
    <button class="btn sm" type="submit">Save availability</button>
  </form>
</div>
<div class="card-pad">
  <h3>Verification documents</h3>
  <form method="post" action="<?= e('dashboard.php?' . 'action=upload-doc') ?>" enctype="multipart/form-data" class="form">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Document type
      <select name="doc_type" required>
        <option value="">Choose…</option>
        <?php $loop_count = jinja_len($doc_types); if (!empty($doc_types)): foreach ($doc_types as $loop_index0 => $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; endif; ?>
      </select>
    </label>
    <label>File (PDF, JPG or PNG, max 5 MB)<input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required></label>
    <button class="btn sm" type="submit">Upload document</button>
  </form>
  <?php $loop_count = jinja_len($docs); if (!empty($docs)): foreach ($docs as $loop_index0 => $d): ?>
  <p>📄 <?= e($d['doc_type']) ?> — <?= e($d['original_name']) ?> <span class="muted">(<?= e($d['uploaded_at']) ?>)</span></p>
  <?php endforeach; else: ?><p class="muted">No documents uploaded yet.</p><?php endif; ?>
</div>
</div>
<div class="cols">
<div>
  <h3>Incoming requests</h3>
  <?php $loop_count = jinja_len($rows); if (!empty($rows)): foreach ($rows as $loop_index0 => $r): ?>
  <div class="row"><div>
    <b><?= e($r['tourist']) ?></b> — <?= e($r['date']) ?> · <?= e($r['guests']) ?> guest(s)<br>
    <span class="muted"><?php if ($r['notes']): ?>“<?= e($r['notes']) ?>” · <?php endif; ?>sent <?= e($r['created_at']) ?></span>
  </div>
  <a class="btn sm ghost" href="<?= e('booking.php?' . 'id=' . urlencode($r['id'])) ?>">💬 Messages</a>
  <?php if (($r['status'] == 'pending')): ?>
  <form method="post" class="inline">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <button formaction="<?= e('dashboard.php?' . 'id=' . urlencode($r['id']) . '&' . 'action=' . urlencode('accept')) ?>" class="btn sm">Accept</button>
    <button formaction="<?= e('dashboard.php?' . 'id=' . urlencode($r['id']) . '&' . 'action=' . urlencode('decline')) ?>" class="btn sm ghost">Decline</button>
  </form>
  <?php elseif (($r['status'] == 'accepted')): ?>
  <form method="post" action="<?= e('dashboard.php?' . 'id=' . urlencode($r['id']) . '&' . 'action=' . urlencode('complete')) ?>">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <button class="btn sm" type="submit">Mark complete</button>
  </form>
  <?php else: ?><span class="pill <?= e($r['status']) ?>"><?= e($r['status']) ?></span><?php endif; ?>
  </div>
  <?php endforeach; else: ?><p class="muted">No requests yet.</p><?php endif; ?>
</div>
<div>
  <h3>Reviews <?php if ($avg): ?><span class="stars">★ <?= e(sprintf("%.1f", $avg)) ?> (<?= e($n) ?>)</span><?php endif; ?></h3>
  <?php $loop_count = jinja_len($reviews); if (!empty($reviews)): foreach ($reviews as $loop_index0 => $r): ?>
  <div class="review"><b><?= e($r['name']) ?></b> · <span class="stars">★<?= e($r['rating']) ?></span> <span class="muted"><?= e($r['created_at']) ?></span><p><?= e($r['comment']) ?></p></div>
  <?php endforeach; else: ?><p class="muted">No reviews yet.</p><?php endif; ?>
</div>
</div>
</div>
