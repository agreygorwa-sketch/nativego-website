<?php $page_title = ($code) . ' · ' . ($title); ?>

<div class="wrap">
  <div class="page-head">
    <h1><?= e($code) ?> — <?= e($title) ?></h1>
    <p><?= e($message) ?></p>
    <p style="margin-top:22px">
      <a class="btn" href="<?= e('index.php') ?>">Back to home</a>
      <?php if (((($code == 403) ?? null) ?: ($code == 404))): ?>
      <a class="btn ghost" href="<?= e('discover.php') ?>">Browse providers</a>
      <?php endif; ?>
    </p>
  </div>
</div>
