<?php
// Terms of Service (Flask: terms). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/terms.php';
require __DIR__ . '/includes/footer.php';
