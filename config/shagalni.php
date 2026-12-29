<?php

return [
    'name' => env('SHAGALNI_NAME', 'شغلني'),
    'name_en' => env('SHAGALNI_NAME_EN', 'Shagalni'),
    'tagline' => env('SHAGALNI_TAGLINE', 'اعمل بثقة'),
    'support_email' => env('SHAGALNI_SUPPORT_EMAIL', 'support@shagalni.example'),

    'theme' => [
        'primary' => env('SHAGALNI_THEME_PRIMARY', '#10b981'),
        'primary_hover' => env('SHAGALNI_THEME_PRIMARY_HOVER', '#059669'),
        'primary_soft' => env('SHAGALNI_THEME_PRIMARY_SOFT', 'rgba(16, 185, 129, 0.14)'),
        'bg' => env('SHAGALNI_THEME_BG', '#080c0a'),
        'surface' => env('SHAGALNI_THEME_SURFACE', '#101714'),
        'surface_elevated' => env('SHAGALNI_THEME_SURFACE_ELEVATED', '#16201c'),
        'border' => env('SHAGALNI_THEME_BORDER', '#22312a'),
        'text' => env('SHAGALNI_THEME_TEXT', '#eef5f1'),
        'muted' => env('SHAGALNI_THEME_MUTED', '#93a89c'),
    ],

    'currency' => 'USD',
    'egp_rate_piasters' => (int) env('SHAGALNI_EGP_RATE_PIASTERS', 5000),
    'commission_rate_bps' => (int) env('SHAGALNI_COMMISSION_BPS', 1000),
    'proposal_edit_window_minutes' => (int) env('SHAGALNI_PROPOSAL_EDIT_MINUTES', 15),

    'auth' => [
        'otp_expiry_minutes' => (int) env('SHAGALNI_OTP_EXPIRY_MINUTES', 10),
        'otp_max_attempts' => (int) env('SHAGALNI_OTP_MAX_ATTEMPTS', 5),
        'otp_resend_cooldown_seconds' => (int) env('SHAGALNI_OTP_COOLDOWN_SECONDS', 60),
        'max_login_attempts' => (int) env('SHAGALNI_MAX_LOGIN_ATTEMPTS', 5),
        'lockout_minutes' => (int) env('SHAGALNI_LOCKOUT_MINUTES', 15),
        'reset_link_minutes' => (int) env('SHAGALNI_RESET_LINK_MINUTES', 30),
    ],

    'wallet' => [
        'earnings_hold_business_days' => (int) env('SHAGALNI_HOLD_BUSINESS_DAYS', 14),
        'weekend_days' => [5, 6],
        'withdrawal_min_cents' => (int) env('SHAGALNI_WITHDRAWAL_MIN_CENTS', 1000),
        'withdrawal_daily_limit_cents' => (int) env('SHAGALNI_WITHDRAWAL_DAILY_LIMIT_CENTS', 50000),
        'security_cooldown_hours' => (int) env('SHAGALNI_SECURITY_COOLDOWN_HOURS', 72),
        'require_kyc_for_first_withdrawal' => (bool) env('SHAGALNI_REQUIRE_KYC_FIRST_WITHDRAWAL', true),
    ],

    'chat' => [
        'max_message_length' => (int) env('SHAGALNI_MAX_MESSAGE_LENGTH', 4000),
        'history_page_size' => 30,
    ],

    'media' => [
        'private_disk' => env('MEDIA_PRIVATE_DISK', env('FILESYSTEM_DISK', 'local')),
        'public_disk' => env('MEDIA_PUBLIC_DISK', 'public'),
        'max_kyc_bytes' => 5 * 1024 * 1024,
        'max_avatar_bytes' => 3 * 1024 * 1024,
        'max_attachment_bytes' => 15 * 1024 * 1024,
        'upload_url_ttl_minutes' => 10,
        'signed_url_ttl_minutes' => 5,
        'kyc_retention_days' => (int) env('SHAGALNI_KYC_RETENTION_DAYS', 365),
    ],

    'queues' => [
        'payments' => 'payments',
        'broadcasts' => 'broadcasts',
        'emails' => 'emails',
        'media' => 'media',
        'notifications' => 'notifications',
        'default' => 'default',
    ],

    'admin_permissions' => [
        'review_projects' => 'مراجعة المشاريع',
        'kyc' => 'توثيق الهوية',
        'withdrawals' => 'طلبات السحب',
        'reports' => 'البلاغات والمحادثات',
        'users' => 'المستخدمون والشارات',
        'payments' => 'المدفوعات والإعدادات',
    ],

    'payments' => [
        'allow_sandbox_simulation' => (bool) env('SHAGALNI_ALLOW_PAYMENT_SIMULATION', env('APP_ENV', 'production') !== 'production'),
        'paymob' => [
            'enabled' => (bool) env('PAYMOB_ENABLED', false),
            'base_url' => rtrim((string) env('PAYMOB_BASE_URL', 'https://accept.paymob.com'), '/'),
            'secret_key' => env('PAYMOB_SECRET_KEY'),
            'public_key' => env('PAYMOB_PUBLIC_KEY'),
            'hmac_secret' => env('PAYMOB_HMAC_SECRET'),
            'integration_ids' => array_values(array_filter(array_map('intval', explode(',', (string) env('PAYMOB_INTEGRATION_IDS', ''))))),
            'wallets_enabled' => (bool) env('PAYMOB_WALLETS_ENABLED', false),
        ],
        'paypal' => [
            'enabled' => (bool) env('PAYPAL_ENABLED', false),
            'mode' => env('PAYPAL_MODE', 'sandbox'),
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET'),
            'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
        ],
    ],

    'performance' => [
        'public_cache_ttl_seconds' => (int) env('SHAGALNI_PUBLIC_CACHE_TTL', 120),
        'max_js_bundle_kb' => 250,
    ],
];
