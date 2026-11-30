<?php
// Admin contact messages (Flask: admin_messages) — mark read/unread, delete.
require __DIR__ . '/../config.php';
$me = require_role('admin');
$active = 'messages';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_GET['action'] ?? '';
    $mid = (int)($_GET['id'] ?? 0);
    $m = q_one('SELECT * FROM messages WHERE id = ?', [$mid]);
    if (!$m) render_error(404, 'Page not found', 'That message does not exist.');
    if ($action === 'toggle') {
        q('UPDATE messages SET `read` = ? WHERE id = ?', [$m['read'] ? 0 : 1, $mid]);
        redirect('messages.php');
    }
    if ($action === 'delete') {
        q('DELETE FROM messages WHERE id = ?', [$mid]);
        log_activity($me['name'], 'message_deleted', 'Contact message from ' . $m['email']);
        flash('Message deleted.', 'ok');
        redirect('messages.php');
    }
    render_error(400, 'Bad request', 'Unknown action.');
}

$msgs = q_all('SELECT * FROM messages ORDER BY id DESC');

require __DIR__ . '/../includes/admin_header.php';
require __DIR__ . '/../views/messages.php';
require __DIR__ . '/../includes/admin_footer.php';
