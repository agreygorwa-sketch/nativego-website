<?php
// Privacy Policy (Flask: privacy). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/privacy.php';
require __DIR__ . '/includes/footer.php';
