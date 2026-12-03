<?php
require __DIR__ . '/config.php';
input(); // only accepts POST
$_SESSION = [];
session_destroy();
respond(200, ['ok' => true]);
