<?php
require __DIR__ . '/config.php';

$in = input();
$email = strtolower(trim((string)($in['email'] ?? '')));
$password = (string)($in['password'] ?? '');

$st = db()->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = ?');
$st->execute([$email]);
$user = $st->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    respond(401, ['ok' => false, 'error' => 'Incorrect email or password.']);
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
respond(200, ['ok' => true, 'user' => ['name' => $user['full_name'], 'email' => $user['email']]]);
