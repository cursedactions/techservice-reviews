<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

require __DIR__ . '/auth.php';

$username = $argv[1] ?? 'admin';
if (!preg_match('/^[a-zA-Z0-9_.-]{1,40}$/D', $username)) {
    fwrite(STDERR, "Логин должен содержать от 1 до 40 латинских букв, цифр или знаков _.-.\n");
    exit(1);
}

$password = bin2hex(random_bytes(10));
$json = json_encode([
    'username' => $username,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);

umask(0077);
$temporaryFile = tempnam(dirname(ADMIN_CONFIG), 'admin-');
if ($temporaryFile === false) {
    fwrite(STDERR, "Не удалось создать файл настроек.\n");
    exit(1);
}

if (file_put_contents($temporaryFile, $json) !== strlen($json) || !rename($temporaryFile, ADMIN_CONFIG)) {
    unlink($temporaryFile);
    fwrite(STDERR, "Не удалось записать настройки администратора.\n");
    exit(1);
}

echo "Логин: $username\nПароль: $password\n";
