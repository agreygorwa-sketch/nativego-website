<?php $page_title = 'Providers'; ?>

<h2>Providers</h2>
<div class="table-wrap"><table>
<tr><th>Business</th><th>Category</th><th>Location</th><th>Price/day</th><th>★</th><th>Bookings</th><th>Status</th><th>Actions</th></tr>
<?php $loop_count = jinja_len($providers); if (!empty($providers)): foreach ($providers as $loop_index0 => $p): ?>
<tr>
  <td><b><?= e($p['business_name']) ?></b></td><td><?= e($p['category']) ?></td><td class="muted"><?= e($p['location']) ?></td>
  <td>KES <?= e(number_format($p['price_per_day'])) ?></td>
  <td><?php if ($p['avg_r']): ?><?= e(sprintf("%.1f", $p['avg_r'])) ?><?php else: ?>—<?php endif; ?></td>
  <td><?= e($p['n_b']) ?></td>
  <td><?php if ($p['verified']): ?><span class="badge">✓ verified</span><?php else: ?><span class="pill pending">pending</span><?php endif; ?></td>
  <td><div class="inline">
    <form method="post" action="<?= e('providers.php?' . 'action=toggle-verify' . '&' . 'id=' . urlencode($p['id'])) ?>">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn sm ghost" type="submit"><?= e(($p['verified'] ? 'Unverify' : 'Verify')) ?></button>
    </form>
    <form method="post" action="<?= e('providers.php?' . 'action=delete' . '&' . 'id=' . urlencode($p['id'])) ?>" onsubmit="return confirm('Delete <?= e($p['business_name']) ?> and ALL its bookings/reviews?')">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn sm danger" type="submit">Delete</button>
    </form>
  </div></td>
</tr>
<?php endforeach; endif; ?>
</table></div>
