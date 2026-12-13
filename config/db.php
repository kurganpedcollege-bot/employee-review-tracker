<?php

$dsn = getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=employee_review_tracker';

return [
    'class' => 'yii\\db\\Connection',
    'dsn' => $dsn,
    'username' => getenv('DB_USERNAME') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'charset' => strpos($dsn, 'pgsql:') === 0 ? 'UTF8' : 'utf8mb4',
];
