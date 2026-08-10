<?php

$defaults = [
    'app_env' => 'local',
    'base_url' => '/StudyMateAI',
    'db_host' => '127.0.0.1',
    'db_name' => 'studymate_db',
    'db_user' => 'root',
    'db_password' => '',
    'gemini_api_key' => trim((string) (getenv('GEMINI_API_KEY') ?: '')),
    'gemini_model' => 'gemini-3.5-flash',
    'max_upload_bytes' => 10 * 1024 * 1024
];

$localFile = __DIR__ . '/local.php';
$local = is_file($localFile) ? require $localFile : [];
$config = array_merge($defaults, is_array($local) ? $local : []);

define('APP_CONFIG', $config);
define('APP_NAME', 'StudyMate AI');
define('BASE_URL', rtrim((string) $config['base_url'], '/'));
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads');
define('MAX_UPLOAD_BYTES', max(1, (int) $config['max_upload_bytes']));

function app_config(string $key, $fallback = null)
{
    return APP_CONFIG[$key] ?? $fallback;
}

function app_url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function request_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}
