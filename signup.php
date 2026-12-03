<?php
require __DIR__ . '/config.php';

$in = input();
$name = trim((string)($in['name'] ?? ''));
$email = strtolower(trim((string)($in['email'] ?? '')));
$password = (string)($in['password'] ?? '');

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    respond(422, ['ok' => false, 'error' => 'Please enter your full name (2 to 100 characters).']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    respond(422, ['ok' => false, 'error' => 'Please enter a valid email address.']);
}
if (strlen($password) < 8) {
    respond(422, ['ok' => false, 'error' => 'Your password must be at least 8 characters.']);
}

$pdo = db();
$check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$check->execute([$email]);
if ($check->fetch()) {
    respond(409, ['ok' => false, 'error' => 'An account with this email already exists. Try logging in.']);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $ins = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
    $ins->execute([$name, $email, $hash]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        respond(409, ['ok' => false, 'error' => 'An account with this email already exists. Try logging in.']);
    }
    respond(500, ['ok' => false, 'error' => 'Could not create the account. Please try again.']);
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$pdo->lastInsertId();
respond(201, ['ok' => true, 'user' => ['name' => $name, 'email' => $email]]);
