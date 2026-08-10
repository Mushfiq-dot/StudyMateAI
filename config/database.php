<?php

require_once __DIR__ . '/app.php';

try {
    $pdo = new PDO(
        'mysql:host=' . app_config('db_host') . ';dbname=' . app_config('db_name') . ';charset=utf8mb4',
        app_config('db_user'),
        app_config('db_password'),
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
            PDO::ATTR_TIMEOUT => 5
        ]
    );
} catch (PDOException $exception) {
    error_log('StudyMate database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit(app_config('app_env', 'local') === 'local'
        ? 'Database connection failed. Check config/local.php and XAMPP MySQL.'
        : 'StudyMate is temporarily unavailable.');
}
