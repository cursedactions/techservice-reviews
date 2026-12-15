<?php

require_once __DIR__ . '/../functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Отправьте отзыв через форму.');
}

$values = [];
foreach (['name', 'date', 'category', 'rating', 'text'] as $field) {
    $value = $_POST[$field] ?? '';
    $values[$field] = is_string($value) ? trim($value) : '';
}

$errors = [];
if ($values['name'] === '' || !preg_match('/^.{1,100}$/usD', $values['name'])) {
    $errors[] = 'Введите имя или никнейм длиной до 100 символов.';
}

$date = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $values['date'])
    ? DateTimeImmutable::createFromFormat('!Y-m-d', $values['date'])
    : false;
if (!$date || $date->format('Y-m-d') !== $values['date'] || $date->format('Y') === '0000') {
    $errors[] = 'Укажите корректную дату.';
}

if (!isset(CATEGORIES[$values['category']])) {
    $errors[] = 'Выберите категорию из списка.';
}

if (!preg_match('/^[1-5]$/D', $values['rating'])) {
    $errors[] = 'Введите целую оценку от 1 до 5.';
}

if ($values['text'] === '' || !preg_match('/^.{1,2000}$/usD', $values['text'])) {
    $errors[] = 'Введите текст отзыва длиной до 2000 символов.';
}

if (!$errors) {
    try {
        $review = $values;
        $review['rating'] = (int) $values['rating'];
        saveReview($review);
        header('Location: index.php?saved=1', true, 303);
        exit;
    } catch (RuntimeException | JsonException $exception) {
        error_log($exception->getMessage());
        http_response_code(500);
        $errors[] = 'Не удалось сохранить отзыв. Попробуйте ещё раз.';
    }
} else {
    http_response_code(422);
}

require __DIR__ . '/index.php';
