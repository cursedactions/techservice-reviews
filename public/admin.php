<?php

require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

startAdminSession();
if (!adminIsSignedIn(adminCredentials())) {
    header('Location: login.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Обновите страницу и повторите выход.');
    }

    $_SESSION = [];
    session_regenerate_id(true);
    header('Location: login.php', true, 303);
    exit;
}

$category = $_GET['category'] ?? '';
$rating = $_GET['rating'] ?? '';
$category = is_string($category) && isset(CATEGORIES[$category]) ? $category : '';
$rating = is_string($rating) && preg_match('/^[1-5]$/D', $rating) ? $rating : '';

$loadError = false;
try {
    $reviews = array_reverse(readReviews());
} catch (RuntimeException | JsonException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    $reviews = [];
    $loadError = true;
}

$reviewsByCategory = array_fill_keys(array_keys(CATEGORIES), []);
foreach ($reviews as $review) {
    $reviewsByCategory[$review['category']][] = $review;
}

$critical = array_filter($reviews, fn ($review) => $review['rating'] <= 2);
$filtered = array_filter($reviews, function ($review) use ($category, $rating) {
    return ($category === '' || $review['category'] === $category)
        && ($rating === '' || $review['rating'] === (int) $rating);
});
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Панель администратора — ТехСервис</title>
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

<main class="container dashboard">
    <div class="dashboard-heading">
        <h1>Панель администратора</h1>
        <form method="post" action="admin.php">
            <input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>">
            <button type="submit">Выйти</button>
        </form>
    </div>
    <?php if ($loadError): ?>
        <p class="notice error" role="alert">Не удалось загрузить отзывы. Обновите страницу позднее.</p>
    <?php else: ?>
        <section class="panel">
            <h2>Средняя оценка</h2>
            <dl class="stats">
                <div>
                    <dt>По всем отзывам</dt>
                    <dd><?= formatAverage($reviews) ?></dd>
                </div>
                <?php foreach (CATEGORIES as $key => $label): ?>
                    <div>
                        <dt><?= escape($label) ?></dt>
                        <dd><?= formatAverage($reviewsByCategory[$key]) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="panel">
            <h2>Критические отзывы</h2>
            <p class="muted">Оценка 1 или 2. Всего: <?= count($critical) ?>.</p>
            <?php if ($critical): ?>
                <?php foreach ($critical as $review): ?>
                    <article class="critical-review">
                        <p><strong><?= escape($review['name']) ?></strong> · <?= $review['rating'] ?> из 5</p>
                        <p class="muted"><?= escape($review['date']) ?> · <?= escape(CATEGORIES[$review['category']]) ?></p>
                        <p class="review-text"><?= escape($review['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Критических отзывов пока нет.</p>
            <?php endif; ?>
        </section>

        <section class="panel">
            <h2>Все отзывы</h2>
            <form method="get" action="admin.php">
                <div class="form-row">
                    <div>
                        <label for="category">Категория</label>
                        <select id="category" name="category">
                            <option value="">Все категории</option>
                            <?php foreach (CATEGORIES as $key => $label): ?>
                                <option value="<?= $key ?>" <?= $category === $key ? 'selected' : '' ?>>
                                    <?= escape($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="rating">Оценка</label>
                        <select id="rating" name="rating">
                            <option value="">Все оценки</option>
                            <?php for ($value = 1; $value <= 5; $value++): ?>
                                <option value="<?= $value ?>" <?= $rating === (string) $value ? 'selected' : '' ?>>
                                    <?= $value ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="submit">Применить фильтр</button>
                    <a href="admin.php">Сбросить</a>
                </div>
            </form>

            <p class="muted">Показано <?= count($filtered) ?> из <?= count($reviews) ?> отзывов.</p>
            <?php if ($filtered): ?>
                <div class="table-wrap">
                    <table aria-label="Список отзывов">
                        <thead>
                            <tr>
                                <th scope="col">Автор</th>
                                <th scope="col">Дата</th>
                                <th scope="col">Категория</th>
                                <th scope="col">Оценка</th>
                                <th scope="col">Отзыв</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filtered as $review): ?>
                                <tr>
                                    <td><?= escape($review['name']) ?></td>
                                    <td class="review-date"><?= escape($review['date']) ?></td>
                                    <td><?= escape(CATEGORIES[$review['category']]) ?></td>
                                    <td><?= $review['rating'] ?></td>
                                    <td class="review-text"><?= escape($review['text']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p><?= $reviews ? 'По выбранным фильтрам отзывов нет.' : 'Отзывов пока нет.' ?></p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
