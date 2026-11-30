<?php
// Guide home (Flask: guide). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/guide_index.php';
require __DIR__ . '/includes/footer.php';
