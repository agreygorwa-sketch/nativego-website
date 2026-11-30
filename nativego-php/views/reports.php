<?php $page_title = 'Reports'; ?>

<h2>Reported cases <span class="count"><?= e($open_n) ?> open</span></h2>
<p class="muted">
  <a href="<?= e('reports.php?' . 'status=' . urlencode('open')) ?>">Open</a> ·
  <a href="<?= e('reports.php?' . 'status=' . urlencode('closed')) ?>">Closed</a> ·
  <a href="<?= e('reports.php?' . 'status=' . urlencode('all')) ?>">All</a>
</p>
<?php if ($rows): ?>
<div class="table-wrap"><table>
  <tr><th>Reported</th><th>Reason</th><th>Details</th><th>By</th><th>Received</th><th>Status</th><th></th></tr>
  <?php $loop_count = jinja_len($rows); if (!empty($rows)): foreach ($rows as $loop_index0 => $r): ?>
  <tr>
    <td><b><?= e($r['business_name']) ?></b><br><span class="muted">provider #<?= e($r['provider_id']) ?></span></td>
    <td><span class="cat"><?= e($r['reason']) ?></span></td>
    <td style="max-width:300px"><?= e($r['details']) ?></td>
    <td><?= e($r['reporter']) ?></td>
    <td class="muted"><?= e($r['created_at']) ?></td>
    <td><?php if (($r['status'] == 'open')): ?><span class="pill pending">open</span><?php else: ?><span class="pill"><?= e($r['action']) ?></span><?php endif; ?></td>
    <td>
      <?php if (($r['status'] == 'open')): ?>
      <div class="inline">
        <form method="post" action="<?= e('reports.php?' . 'id=' . urlencode($r['id']) . '&' . 'action=' . urlencode('dismiss')) ?>" class="inline-form">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn sm ghost" type="submit">Dismiss</button>
        </form>
        <form method="post" action="<?= e('reports.php?' . 'id=' . urlencode($r['id']) . '&' . 'action=' . urlencode('warn')) ?>" class="inline-form">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn sm ghost" type="submit">Warn</button>
        </form>
        <form method="post" action="<?= e('reports.php?' . 'id=' . urlencode($r['id']) . '&' . 'action=' . urlencode('suspend')) ?>" class="inline-form" onsubmit="return confirm('Suspend this provider account? Their listing will be hidden and they will not be able to log in.')">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn sm danger" type="submit">Suspend</button>
        </form>
      </div>
      <?php else: ?><span class="muted"><?= e($r['action']) ?><?php if ($r['resolved_at']): ?> · <?= e($r['resolved_at']) ?><?php endif; ?></span><?php endif; ?>
    </td>
  </tr>
  <?php endforeach; endif; ?>
</table></div>
<?php else: ?>
<p class="muted">No <?= e($status) ?> reports. When tourists report a provider, the case lands here.</p>
<?php endif; ?>
