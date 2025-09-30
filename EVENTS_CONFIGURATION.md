# 🎯 Events Configuration Guide

## Overview

The Otpify package provides comprehensive event control through configuration. You can enable/disable events globally or individually to optimize performance and reduce noise.

## Configuration Options

### Environment Variables

Add these to your `.env` file:

```env
# Global events control
OTPIFY_EVENTS_ENABLED=true

# Individual event controls
OTPIFY_EVENT_OTP_SENDING=true
OTPIFY_EVENT_OTP_SENT=true
OTPIFY_EVENT_OTP_VERIFYING=true
OTPIFY_EVENT_OTP_VERIFIED=true
OTPIFY_EVENT_OTP_VERIFICATION_FAILED=true
```

### Config File

You can also configure events in `config/otpify.php`:

```php
'events' => [
    'enabled' => env('OTPIFY_EVENTS_ENABLED', true),
    'otp_sending' => env('OTPIFY_EVENT_OTP_SENDING', true),
    'otp_sent' => env('OTPIFY_EVENT_OTP_SENT', true),
    'otp_verifying' => env('OTPIFY_EVENT_OTP_VERIFYING', true),
    'otp_verified' => env('OTPIFY_EVENT_OTP_VERIFIED', true),
    'otp_verification_failed' => env('OTPIFY_EVENT_OTP_VERIFICATION_FAILED', true),
],
```

## Event Types

### 1. OtpSending
- **When**: Before OTP code is sent
- **Data**: `$otpifiable`, `$code`, `$data`
- **Use Case**: Logging, validation, rate limiting checks

### 2. OtpSent
- **When**: After OTP code is successfully sent
- **Data**: `$otpifiable`, `$otpifyCode`
- **Use Case**: Logging, notifications, analytics

### 3. OtpVerifying
- **When**: Before OTP verification starts
- **Data**: `$otpifyCode`, `$code`
- **Use Case**: Logging, security checks

### 4. OtpVerified
- **When**: After successful OTP verification
- **Data**: `$otpifyCode`
- **Use Case**: User activation, logging, analytics

### 5. OtpVerificationFailed
- **When**: When OTP verification fails
- **Data**: `$otpifyCode`, `$code`, `$exception`
- **Use Case**: Security monitoring, fraud detection

## Usage Examples

### Enable All Events (Default)

```env
OTPIFY_EVENTS_ENABLED=true
```

### Disable All Events

```env
OTPIFY_EVENTS_ENABLED=false
```

### Selective Event Control

```env
# Enable only critical events
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENT_OTP_SENDING=false
OTPIFY_EVENT_OTP_SENT=true
OTPIFY_EVENT_OTP_VERIFYING=false
OTPIFY_EVENT_OTP_VERIFIED=true
OTPIFY_EVENT_OTP_VERIFICATION_FAILED=true
```

### Production Optimization

```env
# Minimal events for production
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENT_OTP_SENDING=false
OTPIFY_EVENT_OTP_SENT=false
OTPIFY_EVENT_OTP_VERIFYING=false
OTPIFY_EVENT_OTP_VERIFIED=true
OTPIFY_EVENT_OTP_VERIFICATION_FAILED=true
```

### Development/Testing

```env
# All events for debugging
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENT_OTP_SENDING=true
OTPIFY_EVENT_OTP_SENT=true
OTPIFY_EVENT_OTP_VERIFYING=true
OTPIFY_EVENT_OTP_VERIFIED=true
OTPIFY_EVENT_OTP_VERIFICATION_FAILED=true
```

## Performance Impact

### High Performance (Minimal Events)
```env
OTPIFY_EVENTS_ENABLED=false
```
- No event dispatching overhead
- Best for high-traffic applications
- No logging/analytics capabilities

### Balanced Performance
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENT_OTP_SENDING=false
OTPIFY_EVENT_OTP_VERIFYING=false
OTPIFY_EVENT_OTP_SENT=true
OTPIFY_EVENT_OTP_VERIFIED=true
OTPIFY_EVENT_OTP_VERIFICATION_FAILED=true
```
- Only critical events enabled
- Good balance of performance and monitoring

### Full Monitoring
```env
OTPIFY_EVENTS_ENABLED=true
# All events enabled
```
- Complete event tracking
- Best for debugging and analytics
- Slight performance overhead

## Event Listeners

### Basic Listener

```php
// app/Listeners/LogOtpActivity.php
namespace App\Listeners;

use Bbim\Otpify\Events\OtpSent;
use Bbim\Otpify\Events\OtpVerified;

class LogOtpActivity
{
    public function handle($event): void
    {
        if ($event instanceof OtpSent) {
            logger()->info('OTP sent', [
                'user_id' => $event->otpifiable->getKey(),
                'otp_id' => $event->otpifyCode->id,
            ]);
        }

        if ($event instanceof OtpVerified) {
            logger()->info('OTP verified', [
                'user_id' => $event->otpifyCode->otpifiable_id,
                'otp_id' => $event->otpifyCode->id,
            ]);
        }
    }
}
```

### Register Listeners

```php
// app/Providers/EventServiceProvider.php
protected $listen = [
    \Bbim\Otpify\Events\OtpSent::class => [
        \App\Listeners\LogOtpActivity::class,
    ],
    \Bbim\Otpify\Events\OtpVerified::class => [
        \App\Listeners\LogOtpActivity::class,
    ],
];
```

## Dynamic Configuration

You can also control events programmatically:

```php
// Disable events temporarily
config(['otpify.events.enabled' => false]);

// Enable specific event
config(['otpify.events.otp_verified' => true]);

// Check if event should be dispatched
if (config('otpify.events.otp_sending')) {
    // Event will be dispatched
}
```

## Best Practices

1. **Production**: Disable non-essential events
2. **Development**: Enable all events for debugging
3. **Testing**: Use minimal events to avoid noise
4. **Monitoring**: Enable critical events for analytics
5. **Security**: Always enable failure events for monitoring

## Troubleshooting

### Events Not Firing
1. Check `OTPIFY_EVENTS_ENABLED=true`
2. Verify specific event is enabled
3. Ensure listeners are registered
4. Check for configuration cache issues

### Performance Issues
1. Disable unnecessary events
2. Use async listeners for heavy operations
3. Consider event queuing for high traffic

### Configuration Cache
```bash
# Clear config cache after changes
php artisan config:clear
php artisan config:cache
```
