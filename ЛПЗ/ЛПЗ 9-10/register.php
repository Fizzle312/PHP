<?php
$login    = trim($_POST['login'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm  = trim($_POST['confirm'] ?? '');

if (!$login || !$email || !$password || !$confirm) {
    header('Location: register.html?error=empty');
    exit;
}

if ($password !== $confirm) {
    header('Location: register.html?error=mismatch');
    exit;
}

$lines = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    [$storedLogin] = explode(':', $line);
    if ($login === $storedLogin) {
        header('Location: register.html?error=exists');
        exit;
    }
}

file_put_contents('users.txt', "$login:$password:$email\n", FILE_APPEND);

header('Location: index.html?registered=1');
exit;
