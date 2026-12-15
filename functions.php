<?php

const CATEGORIES = [
    'service' => 'Сервис',
    'quality' => 'Качество товара',
    'speed' => 'Скорость работы',
    'support' => 'ИТ-поддержка',
];

const REVIEWS_FILE = __DIR__ . '/data/reviews.json';

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function readReviews(): array
{
    if (!is_file(REVIEWS_FILE)) {
        return [];
    }

    $json = file_get_contents(REVIEWS_FILE);
    if ($json === false) {
        throw new RuntimeException('Не удалось прочитать отзывы.');
    }

    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

function saveReview(array $review): void
{
    $lock = fopen(REVIEWS_FILE . '.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('Не удалось открыть хранилище.');
    }

    $temporaryFile = false;
    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Не удалось заблокировать хранилище.');
        }

        $reviews = readReviews();
        $reviews[] = $review;
        $json = json_encode($reviews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $temporaryFile = tempnam(dirname(REVIEWS_FILE), 'reviews-');

        // Заменяем основной файл только после полной записи нового JSON.
        if ($temporaryFile === false
            || file_put_contents($temporaryFile, $json) !== strlen($json)
            || !rename($temporaryFile, REVIEWS_FILE)) {
            throw new RuntimeException('Не удалось сохранить отзыв.');
        }
    } finally {
        if ($temporaryFile !== false && is_file($temporaryFile)) {
            unlink($temporaryFile);
        }
        fclose($lock);
    }
}

function averageRating(array $reviews): ?float
{
    if ($reviews === []) {
        return null;
    }

    return array_sum(array_column($reviews, 'rating')) / count($reviews);
}

function formatAverage(array $reviews): string
{
    $average = averageRating($reviews);
    return $average === null ? 'Нет оценок' : number_format($average, 2, ',', ' ') . ' из 5';
}
