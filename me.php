<?php
require __DIR__ . '/config.php';

if (empty($_SESSION['user_id'])) {
    respond(200, ['ok' => false]);
}
$st = db()->prepare('SELECT full_name, email FROM users WHERE id = ?');
$st->execute([$_SESSION['user_id']]);
$user = $st->fetch();
if (!$user) {
    session_destroy();
    respond(200, ['ok' => false]);
}
respond(200, ['ok' => true, 'user' => ['name' => $user['full_name'], 'email' => $user['email']]]);
