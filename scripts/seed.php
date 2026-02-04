<?php

declare(strict_types=1);

/**
 * Seed database with demo categories and posts.
 */

use App\Database;

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/config.php';

$db = new Database($config['db']);
$pdo = $db->pdo();

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE post_categories');
$pdo->exec('TRUNCATE TABLE posts');
$pdo->exec('TRUNCATE TABLE categories');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

$categories = [
    ['name' => 'Технологии', 'slug' => 'tech', 'description' => 'Новости и заметки о цифровом мире.'],
    ['name' => 'Путешествия', 'slug' => 'travel', 'description' => 'Истории о городах, маршрутах и впечатлениях.'],
    ['name' => 'Личный рост', 'slug' => 'growth', 'description' => 'Идеи о привычках, продуктивности и балансе.'],
];

$stmt = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)');
foreach ($categories as $category) {
    $stmt->execute($category);
}

$categoryIds = $pdo->query('SELECT id, slug FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);

$posts = [
    [
        'title' => 'Как команды запускают быстрые прототипы',
        'description' => 'Разбираем подходы, которые помогают командам быстро проверять гипотезы.',
        'body' => "Быстрое прототипирование снижает риски и помогает командам концентрироваться на ключевых задачах.\n\nВажно заранее зафиксировать критерии успеха и получить обратную связь от пользователей.",
        'image' => 'images/cover-1.svg',
        'views' => 124,
        'published_at' => '2025-12-18 09:30:00',
        'categories' => ['tech', 'growth'],
    ],
    [
        'title' => 'Набор полезных привычек для коротких дней',
        'description' => 'Подборка практик, которые помогают оставаться в тонусе.',
        'body' => "Короткие дни требуют больше внимания к рутине.\n\nСделайте паузы обязательной частью расписания и фиксируйте прогресс в дневнике.",
        'image' => 'images/cover-2.svg',
        'views' => 89,
        'published_at' => '2025-12-05 12:00:00',
        'categories' => ['growth'],
    ],
    [
        'title' => 'Три лучших маршрута по историческим районам',
        'description' => 'Идеи для прогулок, если хочется увидеть город по-новому.',
        'body' => "Исторические районы раскрывают характер города.\n\nВозьмите удобную обувь и выделите время на небольшие музеи и кофейни.",
        'image' => 'images/cover-3.svg',
        'views' => 201,
        'published_at' => '2025-11-20 08:15:00',
        'categories' => ['travel'],
    ],
    [
        'title' => 'Что нового в инструментах для заметок',
        'description' => 'Сравниваем подходы к хранению мыслей и задач.',
        'body' => "Современные приложения для заметок предлагают гибкие базы знаний.\n\nВыбирайте инструмент под свои сценарии: быстрые наброски или глубокая систематизация.",
        'image' => 'images/cover-2.svg',
        'views' => 75,
        'published_at' => '2025-11-10 14:45:00',
        'categories' => ['tech'],
    ],
    [
        'title' => 'Уикенд в маленьком городе: план на 48 часов',
        'description' => 'Лаконичный план, чтобы увидеть главное и успеть отдохнуть.',
        'body' => "Короткий маршрут лучше строить вокруг центра и одной ключевой точки интереса.\n\nЗапланируйте утреннюю прогулку и вечернюю дегустацию местной кухни.",
        'image' => 'images/cover-1.svg',
        'views' => 156,
        'published_at' => '2025-10-25 10:20:00',
        'categories' => ['travel', 'growth'],
    ],
    [
        'title' => 'Мини-руководство по личному планированию',
        'description' => 'Простая схема, чтобы не тонуть в задачах.',
        'body' => "Разбейте задачи на три уровня: стратегические цели, недельные фокусы и ежедневные шаги.\n\nПересматривайте приоритеты раз в неделю.",
        'image' => 'images/cover-3.svg',
        'views' => 143,
        'published_at' => '2025-10-02 16:00:00',
        'categories' => ['growth'],
    ],
    [
        'title' => 'Гид по цифровой гигиене',
        'description' => 'Советы, чтобы сохранить ясность ума в потоке уведомлений.',
        'body' => "Настройте режимы фокусировки и выделите окно для работы с почтой.\n\nРегулярная чистка входящих помогает сохранять спокойствие.",
        'image' => 'images/cover-1.svg',
        'views' => 98,
        'published_at' => '2025-09-12 11:10:00',
        'categories' => ['tech', 'growth'],
    ],
    [
        'title' => 'Маршрут по набережным и паркам',
        'description' => 'Где искать лучшие виды и отдых у воды.',
        'body' => "Набережные хорошо посещать на рассвете или после заката.\n\nНе забудьте взять термос и камеру.",
        'image' => 'images/cover-2.svg',
        'views' => 64,
        'published_at' => '2025-08-18 09:00:00',
        'categories' => ['travel'],
    ],
    [
        'title' => 'Пять вопросов перед запуском продукта',
        'description' => 'Чек-лист, который помогает избегать лишних рисков.',
        'body' => "Согласуйте ценностное предложение, портрет пользователя и план поддержки.\n\nЗаранее определите метрики успеха и ответственных.",
        'image' => 'images/cover-3.svg',
        'views' => 230,
        'published_at' => '2025-07-01 15:30:00',
        'categories' => ['tech'],
    ],
];

$postStmt = $pdo->prepare(
    'INSERT INTO posts (title, description, body, image, views, published_at)\n     VALUES (:title, :description, :body, :image, :views, :published_at)'
);
$postCategoryStmt = $pdo->prepare(
    'INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)'
);

foreach ($posts as $post) {
    $postStmt->execute([
        'title' => $post['title'],
        'description' => $post['description'],
        'body' => $post['body'],
        'image' => $post['image'],
        'views' => $post['views'],
        'published_at' => $post['published_at'],
    ]);
    $postId = (int) $pdo->lastInsertId();
    foreach ($post['categories'] as $slug) {
        $postCategoryStmt->execute([
            'post_id' => $postId,
            'category_id' => (int) $categoryIds[$slug],
        ]);
    }
}

echo "Seed completed" . PHP_EOL;
