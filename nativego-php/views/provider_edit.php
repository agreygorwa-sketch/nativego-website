<?php $page_title = 'Edit profile'; ?>

<div class="wrap">
<div class="narrow wide">
<h2>Edit business profile</h2>
<form method="post" action="<?= e('dashboard-edit.php') ?>" class="form">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>Business name<input name="business_name" required maxlength="120" value="<?= e($prov['business_name']) ?>"></label>
  <label>Category<select name="category"><?php $loop_count = jinja_len($cats); if (!empty($cats)): foreach ($cats as $loop_index0 => $c): ?><option <?php if (($c == $prov['category'])): ?>selected<?php endif; ?>><?= e($c) ?></option><?php endforeach; endif; ?></select></label>
  <label>Location<input name="location" required maxlength="80" value="<?= e($prov['location']) ?>"></label>
  <label>Price per day (KES)<input name="price_per_day" type="number" min="1" required value="<?= e($prov['price_per_day']) ?>"></label>
  <label>Phone<input name="phone" required maxlength="30" value="<?= e($prov['phone']) ?>"></label>
  <label>Description<textarea name="description" rows="5" maxlength="1000" required><?= e($prov['description']) ?></textarea></label>
  <button class="btn" type="submit">Save changes</button>
  <a class="btn ghost" href="<?= e('dashboard.php') ?>">Cancel</a>
</form>
</div>
</div>
