<?php
// Sign up (Flask: signup). Tourist or provider account.
require __DIR__ . '/config.php';

$cats = array_column(q_all('SELECT DISTINCT category FROM providers ORDER BY category'), 'category')
    ?: ['Safari Guide', 'Water Sports', 'Mountain Guide', 'City Tour',
        'Cultural Experience', 'Fishing', 'Photography'];
$form = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $form = $_POST;
    $name = clean($_POST['name'] ?? '', 80);
    $email = strtolower(clean($_POST['email'] ?? '', 120));
    $pw = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'tourist';
    if (!in_array($role, ['tourist', 'provider'], true)) $role = 'tourist';
    $errors = [];
    if (mb_strlen($name) < 2) $errors[] = 'Please enter your name.';
    if (!valid_email($email)) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($pw) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (q_one('SELECT id FROM users WHERE email = ?', [$email])) {
        $errors[] = 'That email is already registered — log in instead.';
    }
    $biz = [];
    if ($role === 'provider') {
        $biz = [
            'business' => clean($_POST['business'] ?? '', 120),
            'category' => clean($_POST['category'] ?? '', 60),
            'location' => clean($_POST['location'] ?? '', 80),
            'description' => clean($_POST['description'] ?? '', 1000),
            'phone' => clean($_POST['phone'] ?? '', 30),
            'price' => (int)($_POST['price'] ?? 0),
        ];
        if (mb_strlen($biz['business']) < 2) $errors[] = 'Business name is required.';
        if ($biz['location'] === '') $errors[] = 'Location is required.';
        if ($biz['price'] <= 0) $errors[] = 'Price per day must be a positive number.';
        if (mb_strlen($biz['phone']) < 7) $errors[] = 'Please enter a valid phone number.';
        if (mb_strlen($biz['description']) < 10) $errors[] = 'Please describe your services (10+ characters).';
    }
    if ($errors) {
        foreach ($errors as $err) flash($err, 'err');
        http_response_code(400);
        $me = current_user();
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/views/signup.php';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    $now = now_str();
    q('INSERT INTO users(name, email, password, role, active, created_at) VALUES(?, ?, ?, ?, 1, ?)',
      [$name, $email, hash_password($pw), $role, $now]);
    $uid = (int)db()->lastInsertId();
    if ($role === 'provider') {
        q('INSERT INTO providers(user_id, business_name, category, location, description, price_per_day, phone, verified)'
          . ' VALUES(?, ?, ?, ?, ?, ?, ?, 0)',
          [$uid, $biz['business'], $biz['category'] ?: $cats[0], $biz['location'],
           $biz['description'], $biz['price'], $biz['phone']]);
    }
    log_activity($name, 'signup', ucfirst($role) . ' account created (' . $email . ')');
    session_regenerate_id(true);
    $_SESSION['user_id'] = $uid;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    if ($role === 'provider') {
        flash('Account created! Your listing is pending admin verification.', 'ok');
    } else {
        flash('Karibu, ' . $name . '! Your account is ready.', 'ok');
    }
    redirect('index.php');
}
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/signup.php';
require __DIR__ . '/includes/footer.php';
