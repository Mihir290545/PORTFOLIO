<?php

declare(strict_types=1);

use App\Helpers\Env;

return [
    'name' => Env::get('APP_NAME', 'MIHIR PORTFOLIO'),
    'env' => Env::get('APP_ENV', 'production'),
    'debug' => Env::bool('APP_DEBUG', false),
    'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
    'timezone' => Env::get('APP_TIMEZONE', 'Asia/Kolkata'),
    'session' => [
        'name' => Env::get('SESSION_NAME', 'mihir_portfolio_session'),
        'lifetime' => Env::int('SESSION_LIFETIME', 7200),
        'secure' => Env::bool('SESSION_SECURE', false),
    ],
    'csrf_ttl' => Env::int('CSRF_TTL', 7200),
    'mail' => [
        'enabled' => Env::bool('MAIL_ENABLED', false),
        'host' => Env::get('MAIL_HOST', ''),
        'port' => Env::int('MAIL_PORT', 587),
        'username' => Env::get('MAIL_USERNAME', ''),
        'password' => Env::get('MAIL_PASSWORD', ''),
        'encryption' => Env::get('MAIL_ENCRYPTION', 'tls'),
        'from_address' => Env::get('MAIL_FROM_ADDRESS', 'mihiryogurajubhai@gmail.com'),
        'from_name' => Env::get('MAIL_FROM_NAME', 'Mihir Portfolio'),
        'to_address' => Env::get('MAIL_TO_ADDRESS', 'mihiryogurajubhai@gmail.com'),
    ],
    'uploads' => [
        'resume_max_bytes' => 5 * 1024 * 1024, // 5 MB
        'image_max_bytes' => 3 * 1024 * 1024,  // 3 MB
    ],
];
