<?php $page_title = 'Sign up'; ?>

<div class="wrap">
<div class="narrow wide">
<h2>Create your account</h2>
<form method="post" action="<?= e('signup.php') ?>" class="form" id="signup-form">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>Full name<input name="name" required maxlength="80" value="<?= e(($form['name'] ?? '')) ?>"></label>
  <label>Email<input name="email" type="email" required maxlength="120" value="<?= e(($form['email'] ?? '')) ?>"></label>
  <label>Password <span class="muted">(min 8 characters)</span><input name="password" type="password" required minlength="8" autocomplete="new-password"></label>
  <label>I am a…
    <select name="role" id="role-sel">
      <option value="tourist" <?php if ((($form['role'] ?? null) == 'tourist')): ?>selected<?php endif; ?>>🧳 Tourist — discover & book experiences</option>
      <option value="provider" <?php if ((($form['role'] ?? null) == 'provider')): ?>selected<?php endif; ?>>🧭 Local provider — offer your services</option>
    </select>
  </label>
  <div id="provider-fields" style="display:none">
    <hr>
    <h3>Your business <span class="muted">(goes to admin verification)</span></h3>
    <label>Business name<input name="business" maxlength="120" value="<?= e(($form['business'] ?? '')) ?>"></label>
    <label>Category<select name="category"><?php $loop_count = jinja_len($cats); if (!empty($cats)): foreach ($cats as $loop_index0 => $c): ?><option <?php if ((($form['category'] ?? null) == $c)): ?>selected<?php endif; ?>><?= e($c) ?></option><?php endforeach; endif; ?></select></label>
    <label>Location<input name="location" maxlength="80" placeholder="e.g. Watamu" value="<?= e(($form['location'] ?? '')) ?>"></label>
    <label>Price per day (KES)<input name="price" type="number" min="1" value="<?= e(($form['price'] ?? '')) ?>"></label>
    <label>Phone<input name="phone" maxlength="30" placeholder="+254 7…" value="<?= e(($form['phone'] ?? '')) ?>"></label>
    <label>Description<textarea name="description" rows="4" maxlength="1000"><?= e(($form['description'] ?? '')) ?></textarea></label>
  </div>
  <button class="btn" type="submit">Create account</button>
</form>
<p class="muted center">Already have one? <a href="<?= e('login.php') ?>">Log in</a></p>
<p class="fineprint">By continuing you agree to our <a href="<?= e('terms.php') ?>">Terms of Service</a> and <a href="<?= e('privacy.php') ?>">Privacy Policy</a>.</p>

</div>
<script>
(function(){
  var sel = document.getElementById('role-sel'),
      pf = document.getElementById('provider-fields');
  function tog(){ pf.style.display = sel.value === 'provider' ? 'block' : 'none'; }
  sel.addEventListener('change', tog); tog();
})();
</script>
</div>
