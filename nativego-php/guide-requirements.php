<?php
// Guide — Requirements (Flask: guide_requirements). Static page.
require __DIR__ . '/config.php';
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/guide_requirements.php';
require __DIR__ . '/includes/footer.php';
