<?php
// About / How it works (Flask: about).
require __DIR__ . '/config.php';

$prov_n = (int)q_val('SELECT COUNT(*) FROM providers WHERE verified = 1');
$book_n = (int)q_val('SELECT COUNT(*) FROM requests');
$cats = array_column(q_all('SELECT DISTINCT category FROM providers ORDER BY category'), 'category');
$me = current_user();

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/about.php';
require __DIR__ . '/includes/footer.php';
