<?php
// Edit provider profile (Flask: edit_provider).
require __DIR__ . '/config.php';
$me = require_role('provider');

$prov = my_provider($me);
if (!$prov) {
    render_error(404, 'Page not found', 'No provider profile is linked to your account.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $prov['business_name'] = clean($_POST['business_name'] ?? '', 120);
    $prov['category'] = clean($_POST['category'] ?? '', 60);
    $prov['location'] = clean($_POST['location'] ?? '', 80);
    $prov['price_per_day'] = (int)($_POST['price_per_day'] ?? 0);
    $prov['phone'] = clean($_POST['phone'] ?? '', 30);
    $prov['description'] = clean($_POST['description'] ?? '', 1000);
    $errors = [];
    if (mb_strlen($prov['business_name']) < 2) $errors[] = 'Business name is required.';
    if ($prov['location'] === '') $errors[] = 'Location is required.';
    if ($prov['price_per_day'] <= 0) $errors[] = 'Price per day must be a positive number.';
    if (mb_strlen($prov['phone']) < 7) $errors[] = 'Please enter a valid phone number.';
    if (mb_strlen($prov['description']) < 10) $errors[] = 'Description must be 10+ characters.';
    if ($errors) {
        foreach ($errors as $err) flash($err, 'err');
        http_response_code(400);
        $cats = array_column(q_all('SELECT DISTINCT category FROM providers ORDER BY category'), 'category')
            ?: ['Safari Guide', 'Water Sports', 'Mountain Guide', 'City Tour',
                'Cultural Experience', 'Fishing', 'Photography'];
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/views/provider_edit.php';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    q('UPDATE providers SET business_name = ?, category = ?, location = ?, price_per_day = ?, phone = ?, description = ? WHERE id = ?',
      [$prov['business_name'], $prov['category'], $prov['location'], $prov['price_per_day'],
       $prov['phone'], $prov['description'], (int)$prov['id']]);
    log_activity($me['name'], 'profile_updated', $prov['business_name']);
    flash('Profile updated.', 'ok');
    redirect('dashboard.php');
}

$cats = array_column(q_all('SELECT DISTINCT category FROM providers ORDER BY category'), 'category')
    ?: ['Safari Guide', 'Water Sports', 'Mountain Guide', 'City Tour',
        'Cultural Experience', 'Fishing', 'Photography'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/provider_edit.php';
require __DIR__ . '/includes/footer.php';
