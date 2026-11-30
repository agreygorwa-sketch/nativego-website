<?php $page_title = 'Verifications'; ?>

<h2>Verification queue <span class="count"><?= e(jinja_len($pending)) ?></span></h2>
<?php $loop_count = jinja_len($pending); if (!empty($pending)): foreach ($pending as $loop_index0 => $p): ?>
<div class="panel verif">
  <div class="card-top"><span class="cat"><?= e($p['category']) ?></span><span class="pill pending">pending</span></div>
  <h3><?= e($p['business_name']) ?></h3>
  <p class="muted">📍 <?= e($p['location']) ?> · 📞 <?= e($p['phone']) ?><?php if ($p['owner']): ?> · owner: <?= e($p['owner']) ?> (<?= e($p['email']) ?>)<?php endif; ?></p>
  <p><b>KES <?= e(number_format($p['price_per_day'])) ?></b> / day</p>
  <p><?= e($p['description']) ?></p>
  <?php $pdocs = array_filter($docs, function($i) { return ($i['provider_id'] ?? null) == $p['id']; }); ?>
  <?php if ($pdocs): ?>
  <p><b>Uploaded documents:</b></p>
  <?php $loop_count = jinja_len($pdocs); if (!empty($pdocs)): foreach ($pdocs as $loop_index0 => $d): ?>
  <p>📄 <?= e($d['doc_type']) ?> — <a href="<?= e('verifications.php?' . 'doc=' . urlencode($d['id'])) ?>"><?= e($d['original_name']) ?></a> <span class="muted">(<?= e($d['uploaded_at']) ?>)</span></p>
  <?php endforeach; endif; ?>
  <?php else: ?><p class="muted">No documents uploaded.</p><?php endif; ?>
  <div class="inline">
    <form method="post" action="<?= e('verifications.php?' . 'id=' . urlencode($p['id']) . '&' . 'decision=' . urlencode('approve')) ?>">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn" type="submit">✓ Approve & go live</button>
    </form>
    <form method="post" action="<?= e('verifications.php?' . 'id=' . urlencode($p['id']) . '&' . 'decision=' . urlencode('reject')) ?>" onsubmit="return confirm('Reject and delete this application?')">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn ghost" type="submit">Reject</button>
    </form>
  </div>
</div>
<?php endforeach; else: ?><p class="muted">Queue is clear. 🎉</p><?php endif; ?>
<?php $pending_ids = array_column($pending, 'id'); ?>
<?php $extra = array_filter($docs, function($i) use ($pending_ids) { return !in_array($i['provider_id'] ?? null, $pending_ids, true); }); ?>
<?php if ($extra): ?>
<h3 style="margin-top:26px">Documents from verified providers</h3>
<?php $loop_count = jinja_len($extra); if (!empty($extra)): foreach ($extra as $loop_index0 => $d): ?>
<p>📄 <?= e($d['doc_type']) ?> — <a href="<?= e('verifications.php?' . 'doc=' . urlencode($d['id'])) ?>"><?= e($d['original_name']) ?></a> <span class="muted">· provider #<?= e($d['provider_id']) ?> · <?= e($d['uploaded_at']) ?></span></p>
<?php endforeach; endif; ?>
<?php endif; ?>
