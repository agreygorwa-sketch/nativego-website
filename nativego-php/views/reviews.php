<?php $page_title = 'Reviews'; ?>

<h2>Review moderation</h2>
<?php $loop_count = jinja_len($reviews); if (!empty($reviews)): foreach ($reviews as $loop_index0 => $r): ?>
<div class="row"><div>
  <b><?= e($r['tourist']) ?></b> → <b><?= e($r['business_name']) ?></b> · <span class="stars">★<?= e($r['rating']) ?></span>
  <span class="muted"><?= e($r['created_at']) ?></span>
  <p>“<?= e($r['comment']) ?>”</p>
</div>
<form method="post" action="<?= e('reviews.php?' . 'action=delete' . '&' . 'id=' . urlencode($r['id'])) ?>" onsubmit="return confirm('Delete this review?')">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <button class="btn sm danger" type="submit">Delete</button>
</form></div>
<?php endforeach; else: ?><p class="muted">No reviews yet.</p><?php endif; ?>
