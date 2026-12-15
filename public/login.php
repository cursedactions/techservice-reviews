<?php

require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

startAdminSession();
$credentials = adminCredentials();

if (adminIsSignedIn($credentials)) {
    header('Location: admin.php', true, 303);
    exit;
}

$error = '';
$username = '';
if ($credentials === null) {
    http_response_code(503);
    $error = 'Вход ещё не настроен. Выполните команду настройки из README.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = $_POST['password'] ?? null;

    if (!validCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'Обновите страницу и повторите вход.';
    } elseif (is_string($password) && strlen($password) <= 72
        && password_verify($password, $credentials['password_hash'])
        && hash_equals($credentials['username'], $username)) {
        session_regenerate_id(true);
        $_SESSION = ['admin_key' => adminSessionKey($credentials)];
        header('Location: admin.php', true, 303);
        exit;
    } else {
        http_response_code(401);
        $error = 'Неверный логин или пароль.';
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход в панель администратора — ТехСервис</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="index.php">ТехСервис</a>
        <nav aria-label="Основное меню">
            <a href="index.php">Оставить отзыв</a>
            <a href="admin.php" aria-current="page">Панель администратора</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="panel form-panel">
        <h1>Вход в панель администратора</h1>
        <?php if ($error !== ''): ?>
            <p class="notice error" role="alert"><?= escape($error) ?></p>
        <?php endif; ?>
        <?php if ($credentials !== null): ?>
            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>">
                <label for="username">Логин</label>
                <input id="username" name="username" autocomplete="username" maxlength="40"
                       required value="<?= escape($username) ?>">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <button type="submit">Войти</button>
            </form>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
