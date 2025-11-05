<?php
/**
 * Main Configuration File
 * Loads configuration from environment variables
 */

// Load environment variables
require_once __DIR__ . '/env.php';

// Error Reporting - Based on environment
$isProduction = Env::get('APP_ENV', 'development') === 'production';
if ($isProduction) {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Timezone
date_default_timezone_set('Asia/Dubai');

// Site Configuration
define('APP_ENV', Env::get('APP_ENV', 'development'));
define('SITE_NAME', Env::get('APP_NAME', 'Arooha Leisure - Travelshop'));
define('SITE_URL', Env::get('APP_URL', 'http://localhost:8000'));
define('ADMIN_EMAIL', Env::get('ADMIN_EMAIL', 'admin@aroohaleisure.com'));

// Base Paths
define('BASE_PATH', dirname(dirname(__FILE__)));
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('UPLOAD_URL', rtrim(SITE_URL, '/') . '/backend/uploads/');

// Upload Settings
define('MAX_FILE_SIZE', (int)Env::get('MAX_FILE_SIZE', 52428800)); // 50MB default
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);

// Security
define('SESSION_TIMEOUT', (int)Env::get('SESSION_TIMEOUT', 3600));
define('CSRF_TOKEN_NAME', Env::get('CSRF_TOKEN_NAME', 'csrf_token'));
define('JWT_SECRET', Env::get('JWT_SECRET', 'change-this-in-production'));

// Pagination
define('ITEMS_PER_PAGE', (int)Env::get('ITEMS_PER_PAGE', 10));

// CORS Settings - Parse comma-separated origins
$corsOrigins = Env::get('CORS_ALLOWED_ORIGINS', '*');
define('CORS_ALLOWED_ORIGINS', $corsOrigins === '*' ? ['*'] : array_map('trim', explode(',', $corsOrigins)));

// Rate Limiting
define('RATE_LIMIT_ENABLED', Env::get('RATE_LIMIT_ENABLED', 'true') === 'true');
define('RATE_LIMIT_MAX_REQUESTS', (int)Env::get('RATE_LIMIT_MAX_REQUESTS', 5));
define('RATE_LIMIT_WINDOW', (int)Env::get('RATE_LIMIT_WINDOW', 60)); // seconds

// Security Headers
if ($isProduction) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

return [
    'site' => [
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'admin_email' => ADMIN_EMAIL,
        'env' => APP_ENV
    ],
    'paths' => [
        'base' => BASE_PATH,
        'upload' => UPLOAD_PATH,
        'upload_url' => UPLOAD_URL
    ],
    'upload' => [
        'max_size' => MAX_FILE_SIZE,
        'allowed_images' => ALLOWED_IMAGE_TYPES,
        'allowed_videos' => ALLOWED_VIDEO_TYPES
    ],
    'security' => [
        'session_timeout' => SESSION_TIMEOUT,
        'csrf_token_name' => CSRF_TOKEN_NAME,
        'jwt_secret' => JWT_SECRET,
        'cors_origins' => CORS_ALLOWED_ORIGINS,
        'rate_limit' => [
            'enabled' => RATE_LIMIT_ENABLED,
            'max_requests' => RATE_LIMIT_MAX_REQUESTS,
            'window' => RATE_LIMIT_WINDOW
        ]
    ]
];
