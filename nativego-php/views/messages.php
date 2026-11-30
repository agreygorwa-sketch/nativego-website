<?php $page_title = 'Messages'; ?>

<h2>Contact messages <span class="count"><?= e(jinja_len(array_filter($msgs, function($i) { return ($i['read'] ?? null) == 0; }))) ?> unread</span></h2>
<?php if ($msgs): ?>
<div class="table-wrap"><table>
  <tr><th></th><th>From</th><th>Subject</th><th>Message</th><th>Received</th><th></th></tr>
  <?php $loop_count = jinja_len($msgs); if (!empty($msgs)): foreach ($msgs as $loop_index0 => $m): ?>
  <tr class="<?php if ((!$m['read'])): ?>unread-row<?php endif; ?>">
    <td><?php if ((!$m['read'])): ?><span class="pill pending">new</span><?php endif; ?></td>
    <td><b><?= e($m['name']) ?></b><br><span class="muted"><?= e($m['email']) ?></span></td>
    <td><span class="cat"><?= e($m['subject']) ?></span></td>
    <td style="max-width:320px"><?= e($m['message']) ?></td>
    <td class="muted"><?= e($m['created_at']) ?></td>
    <td>
      <div class="inline">
        <form method="post" action="<?= e('messages.php?' . 'action=toggle' . '&' . 'id=' . urlencode($m['id'])) ?>" class="inline-form">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn sm ghost" type="submit"><?php if ($m['read']): ?>Mark unread<?php else: ?>Mark read<?php endif; ?></button>
        </form>
        <form method="post" action="<?= e('messages.php?' . 'action=delete' . '&' . 'id=' . urlencode($m['id'])) ?>" class="inline-form" onsubmit="return confirm('Delete this message?')">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn sm danger" type="submit">Delete</button>
        </form>
      </div>
    </td>
  </tr>
  <?php endforeach; endif; ?>
</table></div>
<?php else: ?>
<p class="muted">No messages yet. When visitors use the contact form, they'll land here.</p>
<?php endif; ?>
