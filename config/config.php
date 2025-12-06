<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'db',
        'port' => (int)(getenv('DB_PORT') ?: 3306),
        'dbname' => getenv('DB_NAME') ?: 'map_app',
        'user' => getenv('DB_USER') ?: 'map_user',
        'password' => getenv('DB_PASSWORD') ?: 'map_pass',
        'charset' => 'utf8mb4',
    ],
];

