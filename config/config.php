<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'name' => getenv('DB_NAME') ?: 'blogtest',
        'user' => getenv('DB_USER') ?: 'blogtest',
        'pass' => getenv('DB_PASS') ?: 'blogtest',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => '',
        'per_page' => 6,
    ],
];
