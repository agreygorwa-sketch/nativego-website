<?php $page_title = 'Bookings'; ?>

<h2>Bookings</h2>
<div class="tabs">
<?php $loop_count = jinja_len(['all', 'pending', 'accepted', 'completed', 'declined', 'cancelled']); if (!empty(['all', 'pending', 'accepted', 'completed', 'declined', 'cancelled'])): foreach (['all', 'pending', 'accepted', 'completed', 'declined', 'cancelled'] as $loop_index0 => $s): ?>
<a href="<?= e('bookings.php?' . 'status=' . urlencode($s)) ?>" class="<?php if (($status == $s)): ?>on<?php endif; ?>"><?= e($s) ?></a>
<?php endforeach; endif; ?>
</div>
<div class="table-wrap"><table>
<tr><th>ID</th><th>Tourist</th><th>Provider</th><th>Date</th><th>Guests</th><th>Value</th><th>Status</th><th>Requested</th></tr>
<?php $loop_count = jinja_len($rows); if (!empty($rows)): foreach ($rows as $loop_index0 => $r): ?>
<tr><td><?= e($r['id']) ?></td><td><?= e($r['tourist']) ?></td><td><?= e($r['business_name']) ?></td>
<td><?= e($r['date']) ?></td><td><?= e($r['guests']) ?></td>
<td>KES <?= e(number_format(($r['price_per_day'] * $r['guests']))) ?></td>
<td><span class="pill <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
<td class="muted"><?= e($r['created_at']) ?></td></tr>
<?php endforeach; else: ?><tr><td colspan="8" class="muted">No bookings with this status.</td></tr><?php endif; ?>
</table></div>
