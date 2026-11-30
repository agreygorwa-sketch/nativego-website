<?php
// Trust & Safety (Flask: safety). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/safety.php';
require __DIR__ . '/includes/footer.php';
