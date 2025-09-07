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