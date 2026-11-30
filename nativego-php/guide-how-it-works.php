<?php
// Guide — How It Fits Together (Flask: guide_how_it_works). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/guide_how_it_works.php';
require __DIR__ . '/includes/footer.php';
