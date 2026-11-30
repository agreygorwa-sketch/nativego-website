<?php
// For providers (Flask: for_providers).
require __DIR__ . '/config.php';
$prov_n = (int)q_val('SELECT COUNT(*) FROM providers WHERE verified = 1');
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/for_providers.php';
require __DIR__ . '/includes/footer.php';
