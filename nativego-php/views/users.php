<?php $page_title = 'Users'; ?>

<h2>Users</h2>
<form class="search slim" method="get" action="<?= e('users.php') ?>">
  <input name="q" placeholder="Search name or email…" value="<?= e($q) ?>">
  <button class="btn sm" type="submit">Search</button>
</form>
<div class="table-wrap"><table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
<?php $loop_count = jinja_len($users); if (!empty($users)): foreach ($users as $loop_index0 => $u): ?>
<tr class="<?php if ((!$u['active'])): ?>inactive<?php endif; ?>">
  <td><?= e($u['id']) ?></td><td><?= e($u['name']) ?></td><td class="muted"><?= e($u['email']) ?></td>
  <td>
    <form method="post" action="<?= e('users.php?' . 'action=role' . '&' . 'id=' . urlencode($u['id'])) ?>" class="inline">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <select name="role" onchange="this.form.submit()">
        <?php $loop_count = jinja_len(['tourist', 'provider', 'admin']); if (!empty(['tourist', 'provider', 'admin'])): foreach (['tourist', 'provider', 'admin'] as $loop_index0 => $r): ?>
        <option value="<?= e($r) ?>" <?php if (($r == $u['role'])): ?>selected<?php endif; ?>><?= e($r) ?></option>
        <?php endforeach; endif; ?>
      </select>
    </form>
  </td>
  <td><span class="pill <?= e(($u['active'] ? 'accepted' : 'declined')) ?>"><?= e(($u['active'] ? 'active' : 'deactivated')) ?></span></td>
  <td class="muted"><?= e($u['created_at']) ?></td>
  <td>
    <form method="post" action="<?= e('users.php?' . 'action=toggle' . '&' . 'id=' . urlencode($u['id'])) ?>" class="inline">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn sm <?php if ($u['active']): ?>ghost<?php endif; ?>" type="submit"><?= e(($u['active'] ? 'Deactivate' : 'Reactivate')) ?></button>
    </form>
  </td>
</tr>
<?php endforeach; endif; ?>
</table></div>
