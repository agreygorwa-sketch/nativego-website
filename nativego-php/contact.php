<?php
// Contact (Flask: contact). Messages are saved to the DB and, when a
// Resend API key is set, emailed to the company (fail-soft).
require __DIR__ . '/config.php';

function send_contact_email(string $name, string $email, string $subject, string $message): bool
{
    $key = getenv('RESEND_API_KEY') ?: '';
    if ($key === '') return false;
    $payload = json_encode([
        'from' => 'NativeGo <onboarding@resend.dev>',
        'to' => [CONTACT_EMAIL],
        'reply_to' => $email,
        'subject' => 'NativeGo contact — ' . $subject,
        'text' => "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\n{$message}",
    ]);
    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Authorization: Bearer {$key}\r\nContent-Type: application/json\r\n",
            'content' => $payload,
            'timeout' => 10,
            'ignore_errors' => true,
        ],
    ]);
    $resp = @file_get_contents('https://api.resend.com/emails', false, $ctx);
    if ($resp === false) return false;
    $code = 0;
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $code = (int)$m[1];
    }
    return $code >= 200 && $code < 300;
}

$subjects = CONTACT_SUBJECTS;
$form = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $form = $_POST;
    $name = clean($_POST['name'] ?? '', 80);
    $email = strtolower(clean($_POST['email'] ?? '', 120));
    $subject = $_POST['subject'] ?? '';
    $message = clean($_POST['message'] ?? '', 2000);
    $errors = [];
    if (mb_strlen($name) < 2) $errors[] = 'Please enter your name.';
    if (!valid_email($email)) $errors[] = 'Please enter a valid email address.';
    if (!in_array($subject, $subjects, true)) $errors[] = 'Please choose a subject.';
    if (mb_strlen($message) < 10) $errors[] = 'Please write a message (10+ characters).';
    if ($errors) {
        foreach ($errors as $err) flash($err, 'err');
        http_response_code(400);
        $me = current_user();
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/views/contact.php';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    q('INSERT INTO messages(name, email, subject, message, created_at) VALUES(?, ?, ?, ?, ?)',
      [$name, $email, $subject, $message, now_str()]);
    $me = current_user();
    log_activity($me ? $me['name'] : $name, 'contact_message', $subject . ' from ' . $email);
    send_contact_email($name, $email, $subject, $message);
    flash("Message sent! We'll get back to you within 24 hours.", 'ok');
    redirect('contact.php');
}
$me = current_user();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/contact.php';
require __DIR__ . '/includes/footer.php';
