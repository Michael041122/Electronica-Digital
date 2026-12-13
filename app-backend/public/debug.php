<?php
header('Content-Type: application/json');
echo json_encode([
    'php_version' => PHP_VERSION,
    'app_key' => getenv('APP_KEY') ?: 'NOT_SET',
    'app_url' => getenv('APP_URL') ?: 'NOT_SET',
    'app_env' => getenv('APP_ENV') ?: 'NOT_SET',
    'db_host' => getenv('DB_HOST') ?: 'NOT_SET',
    'db_name' => getenv('DB_DATABASE') ?: 'NOT_SET',
    'db_user' => getenv('DB_USERNAME') ?: 'NOT_SET',
    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
], JSON_PRETTY_PRINT);