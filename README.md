# Otpify - Laravel OTP Verification

A comprehensive Laravel package for OTP (One-Time Password) verification with multiple drivers support including SMS, Email, and external services.

## Features

- 🚀 Multiple drivers support (SMS, Email, Absher, Authorization)
- 🔒 Secure OTP generation and validation
- ⏰ Configurable expiration times
- 📱 Easy integration with existing Laravel projects
- 🧪 Fake drivers for testing
- 🌐 Multi-language support

## Installation

```bash
composer require bbim/otpify
```

## Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --provider="Bbim\Otpify\Providers\OtpifyServiceProvider"
```

## Usage

### Basic Usage

```php
use Bbim\Otpify\Facades\Otpify;

// Generate OTP
$otp = Otpify::generate('user@example.com');

// Verify OTP
$isValid = Otpify::verify('user@example.com', '123456');
```

### Available Drivers

- **Email Driver**: Send OTP via email
- **SMS Driver**: Send OTP via SMS (Twilio integration)
- **Absher Driver**: Integration with Absher service
- **Authorization Driver**: Custom authorization flow
- **Fake Driver**: For testing purposes

## Requirements

- PHP >= 8.2
- Laravel >= 10.0

## License

MIT License