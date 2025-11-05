<?php
/**
 * Database Configuration
 * Loads credentials from environment variables
 */

// Load environment if not already loaded
if (!class_exists('Env')) {
    require_once __DIR__ . '/env.php';
}

return [
    'host' => Env::get('DB_HOST', 'localhost'),
    'database' => Env::get('DB_DATABASE', 'travelshop_local'),
    'username' => Env::get('DB_USERNAME', 'root'),
    'password' => Env::get('DB_PASSWORD', ''),
    'charset' => Env::get('DB_CHARSET', 'utf8mb4'),
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => Env::get('DB_PREFIX', 'ts_')
];
