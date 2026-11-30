<?php
// FAQ (Flask: faq). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/faq.php';
require __DIR__ . '/includes/footer.php';
