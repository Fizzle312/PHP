<?php
$login    = trim($_POST['login'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$login || !$password) {
    header('Location: index.html?error=1');
    exit;
}

$lines = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    [$storedLogin, $storedPassword] = explode(':', $line);
    if ($login === $storedLogin && $password === $storedPassword) {
        echo "<!DOCTYPE html><html lang='ru'><head><meta charset='UTF-8'><title>Добро пожаловать</title></head>
        <body><h2>Добро пожаловать, " . htmlspecialchars($login) . "!</h2><a href='index.html'>Выйти</a></body></html>";
        exit;
    }
}

header('Location: index.html?error=1');
exit;
