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
    'mail' => [
        'from_email' => getenv('MAIL_FROM_EMAIL') ?: 'email@gmail.com',
        'from_name' => getenv('MAIL_FROM_NAME') ?: 'MapWeave',
        'smtp_server' => getenv('SMTP_SERVER') ?: 'smtp.gmail.com',
        'smtp_port' => (int)(getenv('SMTP_PORT') ?: 587),
        'smtp_user' => getenv('SMTP_USER') ?: 'email@gmail.com',
        'smtp_password' => getenv('SMTP_PASSWORD') ?: 'abcd abcd abcd abcd',
    ],
];
