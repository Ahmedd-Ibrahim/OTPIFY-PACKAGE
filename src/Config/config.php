<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default OTP Driver
    |--------------------------------------------------------------------------
    |
    | This option defines the default OTP driver that will be used for
    | sending OTP codes. You may set this to any of the connections
    | defined in the "drivers" array below.
    |
    */
    'default' => env('OTPIFY_DRIVER', 'fake_absher'),

    /*
    |--------------------------------------------------------------------------
    | Legacy Configuration
    |--------------------------------------------------------------------------
    |
    | These configurations are maintained for backward compatibility with
    | the existing Otpify library implementation.
    |
    */
    'code_length' => env('OTPIFY_CODE_LENGTH', 6),
    'verification_code_length' => env('VERIFICATION_CODE_LENGTH', 6),
    'authorized_token_length' => env('AUTHORIZED_TOKEN_LENGTH', 40),
    'code_expiration_time' => env('OTPIFY_EXPIRATION_MINUTES', 3),
    'forget_password_tries_number' => env('OTPIFY_FORGET_PASSWORD_TRIES_NUMBER', 5),
    'default_auth_driver' => env('OTPIFY_AUTHORIZATION_DEFAULT_DRIVER', 'fake_authorization'),

    /*
    |--------------------------------------------------------------------------
    | OTP Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the OTP behavior including expiration time,
    | cooldown periods, attempt limits, and lockout durations.
    |
    */
    'otp' => [
        'expiration_minutes' => env('OTPIFY_EXPIRATION_MINUTES', 3),      // 3 minutes expiry
        'resend_cooldown_seconds' => env('OTPIFY_RESEND_COOLDOWN', 60),   // 60 seconds before resend
        'max_attempts' => env('OTPIFY_MAX_ATTEMPTS', 3),                  // 3 attempts allowed
        'lockout_minutes' => env('OTPIFY_LOCKOUT_MINUTES', 30),           // 30 minutes lockout after max attempts
        'code_length' => env('OTPIFY_CODE_LENGTH', 6),                    // 6-digit OTP codes
    ],

    /*
    |--------------------------------------------------------------------------
    | Verification Methods
    |--------------------------------------------------------------------------
    |
    | Map drivers to their verification methods (email or phone).
    |
    */
    'verification_methods' => [
        'twilio' => 'phone',
        'email' => 'email',
        'fake_absher' => 'email',
        'absher' => 'email',
        'fake_authorization' => 'email',
        'authorization' => 'email',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Drivers
    |--------------------------------------------------------------------------
    |
    | Register your own custom OTP drivers here.
    |
    | Example:
    | 'custom_drivers' => [
    |     'whatsapp' => \App\Otpify\Drivers\WhatsAppDriver::class,
    | ],
    |
    */
    'custom_drivers' => [
        // Add your custom drivers here
    ],

    /*
    |--------------------------------------------------------------------------
    | Models
    |--------------------------------------------------------------------------
    |
    | Specify which models to use for OTP functionality. You can override
    | these with your own models if you need custom functionality.
    |
    */
    'models' => [
        'otp_code' => \Bbim\Otpify\Models\OtpifyCode::class,
        'authorization_token' => \Bbim\Otpify\Models\AuthorizationToken::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting for OTP operations to prevent abuse.
    |
    */
    'rate_limiting' => [
        'enabled' => env('OTPIFY_RATE_LIMITING_ENABLED', true),
        'max_sends' => env('OTPIFY_MAX_SENDS', 3),
        'decay_minutes' => env('OTPIFY_RATE_LIMIT_DECAY', 10),
        'max_verify_attempts' => env('OTPIFY_MAX_VERIFY_ATTEMPTS', 5),
        'lockout_minutes' => env('OTPIFY_LOCKOUT_MINUTES', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Events Configuration
    |--------------------------------------------------------------------------
    |
    | Control which OTP events are dispatched. You can enable/disable
    | specific events to optimize performance or reduce noise.
    |
    | Global Control:
    | - enabled: Master switch for all events
    | - individual: Control each event separately
    |
    */
    'events' => [
        // Master switch - controls all events
        'enabled' => env('OTPIFY_EVENTS_ENABLED', true),

        // Individual event controls
        'individual' => [
            'otp_sending' => env('OTPIFY_EVENT_OTP_SENDING', true),
            'otp_sent' => env('OTPIFY_EVENT_OTP_SENT', true),
            'otp_verifying' => env('OTPIFY_EVENT_OTP_VERIFYING', true),
            'otp_verified' => env('OTPIFY_EVENT_OTP_VERIFIED', true),
            'otp_verification_failed' => env('OTPIFY_EVENT_OTP_VERIFICATION_FAILED', true),
        ],

        // Quick presets for common scenarios
        'presets' => [
            'all_enabled' => [
                'otp_sending' => true,
                'otp_sent' => true,
                'otp_verifying' => true,
                'otp_verified' => true,
                'otp_verification_failed' => true,
            ],
            'all_disabled' => [
                'otp_sending' => false,
                'otp_sent' => false,
                'otp_verifying' => false,
                'otp_verified' => false,
                'otp_verification_failed' => false,
            ],
            'critical_only' => [
                'otp_sending' => false,
                'otp_sent' => true,
                'otp_verifying' => false,
                'otp_verified' => true,
                'otp_verification_failed' => true,
            ],
            'debug_mode' => [
                'otp_sending' => true,
                'otp_sent' => true,
                'otp_verifying' => true,
                'otp_verified' => true,
                'otp_verification_failed' => true,
            ],
        ],

        // Current preset (can be overridden by individual settings)
        'preset' => env('OTPIFY_EVENTS_PRESET', 'all_enabled'),
    ],

    /*
    |--------------------------------------------------------------------------
    | OTP Drivers
    |--------------------------------------------------------------------------
    |
    | Here you may configure OTP drivers for your application. Different
    | drivers may be used for different environments or use cases.
    |
    */
    'drivers' => [
        'fake_absher' => [
            'test_code' => env('OTPIFY_TEST_CODE', '2023'),
            'mock_phone' => env('OTPIFY_MOCK_PHONE', '+966500000099'),
        ],

        'absher' => [
            'api_key' => env('ABSHER_API_KEY'),
            'base_url' => env('ABSHER_HOST', 'http://158.101.230.247/TCC-Web/api/iam/otp'),
        ],

        'email' => [
            'from' => env('MAIL_FROM_ADDRESS'),
            'name' => env('MAIL_FROM_NAME'),
        ],

        'twilio' => [
            'sid' => env('OTPIFY_TWILIO_SID'),
            'token' => env('OTPIFY_TWILIO_TOKEN'),
            'from_phone' => env('OTPIFY_TWILIO_FROM'),
            'verify_sid' => env('OTPIFY_TWILIO_VERIFY_SID', null),
            'ssl_verify_host' => env('OTPIFY_TWILIO_SSL_VERIFY_HOST', false),
            'ssl_verify_peer' => env('OTPIFY_TWILIO_SSL_VERIFY_PEER', false),
        ],
    ],
];
