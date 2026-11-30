<?php $page_title = 'Activity log'; ?>

<h2>Activity log</h2>
<p class="muted"><?= e($total) ?> entr<?= e((($total == 1) ? 'y' : 'ies')) ?> — newest first. Every signup, booking, verification, role change and deletion on the system is recorded here.</p>
<form class="search slim" method="get" action="<?= e('activity.php') ?>">
  <select name="action">
    <option value="">All actions</option>
    <?php $loop_count = jinja_len($actions); if (!empty($actions)): foreach ($actions as $loop_index0 => $a): ?>
    <option value="<?= e($a) ?>" <?php if (($action == $a)): ?>selected<?php endif; ?>><?= e(str_replace('_', ' ', $a)) ?></option>
    <?php endforeach; endif; ?>
  </select>
  <input type="text" name="q" placeholder="Search actor or detail…" value="<?= e($q) ?>">
  <button class="btn sm" type="submit">Filter</button>
  <?php if ((($action ?? null) ?: $q)): ?><a class="btn ghost sm" href="<?= e('activity.php') ?>">Clear</a><?php endif; ?>
</form>
<div class="table-wrap"><table>
<tr><th>ID</th><th>When</th><th>Actor</th><th>Action</th><th>Detail</th></tr>
<?php $loop_count = jinja_len($rows); if (!empty($rows)): foreach ($rows as $loop_index0 => $r): ?>
<tr><td><?= e($r['id']) ?></td><td class="muted"><?= e($r['created_at']) ?></td><td><?= e($r['actor']) ?></td>
<td><span class="act-tag"><?= e(str_replace('_', ' ', $r['action'])) ?></span></td><td><?= e($r['detail']) ?></td></tr>
<?php endforeach; else: ?><tr><td colspan="5" class="muted">No activity matches this filter.</td></tr><?php endif; ?>
</table></div>
<?php if (($pages > 1)): ?>
<p class="muted" style="margin-top:14px">
  <?php if (($page > 1)): ?><a class="btn ghost sm" href="<?= e('activity.php?' . 'action=' . urlencode($action) . '&' . 'q=' . urlencode($q) . '&' . 'page=' . urlencode(($page - 1))) ?>">← Previous</a><?php endif; ?>
  Page <?= e($page) ?> of <?= e($pages) ?>
  <?php if (($page < $pages)): ?><a class="btn ghost sm" href="<?= e('activity.php?' . 'action=' . urlencode($action) . '&' . 'q=' . urlencode($q) . '&' . 'page=' . urlencode(($page + 1))) ?>">Next →</a><?php endif; ?>
</p>
<?php endif; ?>
