<?php $page_title = 'Log in'; ?>

<div class="wrap">
<div class="narrow">
<h2>Log in</h2>
<form method="post" action="<?= e('login.php?' . 'next=' . urlencode(($_GET['next'] ?? ''))) ?>" class="form">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>Email<input name="email" type="email" required autocomplete="email"></label>
  <label>Password<input name="password" type="password" required autocomplete="current-password"></label>
  <button class="btn" type="submit">Log in</button>
</form>
<p class="muted center">No account? <a href="<?= e('signup.php') ?>">Sign up</a></p>
<p class="fineprint">By continuing you agree to our <a href="<?= e('terms.php') ?>">Terms of Service</a> and <a href="<?= e('privacy.php') ?>">Privacy Policy</a>.</p>
</div>
</div>
