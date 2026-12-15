<?php

require_once __DIR__ . '/../functions.php';

$values = $values ?? ['name' => '', 'date' => date('Y-m-d'), 'category' => '', 'rating' => '', 'text' => ''];
$errors = $errors ?? [];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Оставить отзыв — ТехСервис</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="index.php">ТехСервис</a>
        <nav aria-label="Основное меню">
            <a href="index.php" aria-current="page">Оставить отзыв</a>
            <a href="admin.php">Панель администратора</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="panel form-panel">
        <h1>Оставить отзыв</h1>
        <p class="muted">Расскажите о своём опыте обращения в мастерскую «ТехСервис».</p>

        <?php if (($_GET['saved'] ?? '') === '1' && !$errors): ?>
            <p class="notice success" role="status">Спасибо! Ваш отзыв сохранён.</p>
        <?php endif; ?>

        <div class="notice error" id="form-errors" role="alert" <?= $errors ? '' : 'hidden' ?>>
            <?php foreach ($errors as $error): ?>
                <p><?= escape($error) ?></p>
            <?php endforeach; ?>
        </div>

        <form id="review-form" action="save_review.php" method="post">
            <label for="name">ФИО или никнейм</label>
            <input id="name" name="name" maxlength="100" required value="<?= escape($values['name']) ?>">

            <div class="form-row">
                <div>
                    <label for="date">Дата</label>
                    <input type="date" id="date" name="date" min="0001-01-01" max="9999-12-31"
                           required value="<?= escape($values['date']) ?>">
                </div>
                <div>
                    <label for="category">Категория</label>
                    <select id="category" name="category" required>
                        <option value="">Выберите категорию</option>
                        <?php foreach (CATEGORIES as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $values['category'] === $key ? 'selected' : '' ?>>
                                <?= escape($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <fieldset class="rating">
                <legend>Оценка от 1 до 5</legend>
                <div class="stars">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <input type="radio" name="rating" id="rating-<?= $star ?>" value="<?= $star ?>"
                               aria-label="<?= $star ?> из 5" required
                               <?= $values['rating'] === (string) $star ? 'checked' : '' ?>>
                        <label for="rating-<?= $star ?>"><span aria-hidden="true">★</span></label>
                    <?php endfor; ?>
                </div>
            </fieldset>

            <label for="text">Текст отзыва или жалобы</label>
            <textarea id="text" name="text" rows="5" maxlength="2000" required><?= escape($values['text']) ?></textarea>

            <button type="submit">Отправить отзыв</button>
        </form>
    </section>
</main>
</body>
</html>
