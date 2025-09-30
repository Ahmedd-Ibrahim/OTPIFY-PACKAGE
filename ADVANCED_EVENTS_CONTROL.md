# 🎯 Advanced Events Control System

## Overview

The Otpify package now features a comprehensive event control system that allows you to manage OTP events at multiple levels with granular control and easy presets.

## 🏗️ Architecture

### Three-Level Control System

1. **Global Control** - Master switch for all events
2. **Preset Control** - Predefined event configurations
3. **Individual Control** - Fine-grained control per event

### Priority Order

```
Individual Settings > Preset Settings > Default (true)
```

## 🎛️ Configuration Levels

### 1. Global Control

```env
# Master switch - controls all events
OTPIFY_EVENTS_ENABLED=true
```

### 2. Preset Control

```env
# Set current preset
OTPIFY_EVENTS_PRESET=all_enabled
```

Available presets:
- `all_enabled` - All events enabled (default)
- `all_disabled` - All events disabled
- `critical_only` - Only critical events
- `debug_mode` - All events for debugging

### 3. Individual Control

```env
# Override specific events
OTPIFY_EVENT_OTP_SENDING=true
OTPIFY_EVENT_OTP_SENT=true
OTPIFY_EVENT_OTP_VERIFYING=false
OTPIFY_EVENT_OTP_VERIFIED=true
OTPIFY_EVENT_OTP_VERIFICATION_FAILED=true
```

## 🚀 Usage Methods

### Method 1: Environment Variables

```env
# Global control
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=critical_only

# Individual overrides
OTPIFY_EVENT_OTP_SENDING=false
OTPIFY_EVENT_OTP_VERIFIED=true
```

### Method 2: Configuration File

```php
// config/otpify.php
'events' => [
    'enabled' => true,
    'preset' => 'critical_only',
    'individual' => [
        'otp_sending' => false,
        'otp_verified' => true,
    ],
],
```

### Method 3: Command Line

```bash
# Show status
php artisan otpify:events status

# Enable all
php artisan otpify:events enable --all

# Disable all
php artisan otpify:events disable --all

# Enable specific event
php artisan otpify:events enable --event otp_sent

# Disable specific event
php artisan otpify:events disable --event otp_sending

# Set preset
php artisan otpify:events preset --preset critical_only

# Reset to defaults
php artisan otpify:events reset
```

### Method 4: Programmatic Control

```php
use Bbim\Otpify\Helpers\EventController;

// Global control
EventController::enableAll();
EventController::disableAll();

// Preset control
EventController::setPreset('critical_only');

// Individual control
EventController::enableEvent('otp_sent');
EventController::disableEvent('otp_sending');

// Status checking
$isEnabled = EventController::isEventEnabled('otp_verified');
$allStatus = EventController::getAllEventsStatus();
$config = EventController::getConfiguration();

// Custom configuration
EventController::applyConfiguration([
    'enabled' => true,
    'preset' => 'critical_only',
    'individual' => [
        'otp_sending' => false,
        'otp_verified' => true,
    ]
]);
```

## 📊 Preset Details

### all_enabled (Default)
```php
[
    'otp_sending' => true,
    'otp_sent' => true,
    'otp_verifying' => true,
    'otp_verified' => true,
    'otp_verification_failed' => true,
]
```
**Use Case**: Development, debugging, full monitoring

### all_disabled
```php
[
    'otp_sending' => false,
    'otp_sent' => false,
    'otp_verifying' => false,
    'otp_verified' => false,
    'otp_verification_failed' => false,
]
```
**Use Case**: High-performance production, minimal overhead

### critical_only
```php
[
    'otp_sending' => false,
    'otp_sent' => true,
    'otp_verifying' => false,
    'otp_verified' => true,
    'otp_verification_failed' => true,
]
```
**Use Case**: Production with essential monitoring

### debug_mode
```php
[
    'otp_sending' => true,
    'otp_sent' => true,
    'otp_verifying' => true,
    'otp_verified' => true,
    'otp_verification_failed' => true,
]
```
**Use Case**: Debugging, testing, development

## 🎯 Event Types

| Event | When | Data | Use Case |
|-------|------|------|----------|
| `otp_sending` | Before OTP sent | `$otpifiable`, `$code`, `$data` | Logging, validation |
| `otp_sent` | After OTP sent | `$otpifiable`, `$otpifyCode` | Analytics, notifications |
| `otp_verifying` | Before verification | `$otpifyCode`, `$code` | Security checks |
| `otp_verified` | After successful verification | `$otpifyCode` | User activation |
| `otp_verification_failed` | After failed verification | `$otpifyCode`, `$code`, `$exception` | Security monitoring |

## 🔧 Advanced Usage

### Dynamic Configuration

```php
// Runtime configuration changes
config(['otpify.events.enabled' => false]);

// Check current status
$config = EventController::getConfiguration();
echo "Global: " . ($config['global_enabled'] ? 'Enabled' : 'Disabled');
echo "Preset: " . $config['current_preset'];

// Toggle specific event
EventController::toggleEvent('otp_sent');
```

### Custom Presets

```php
// Add custom preset to config
'presets' => [
    'my_custom' => [
        'otp_sending' => false,
        'otp_sent' => true,
        'otp_verifying' => false,
        'otp_verified' => true,
        'otp_verification_failed' => false,
    ],
],

// Use custom preset
EventController::setPreset('my_custom');
```

### Conditional Event Dispatching

```php
// In your driver or trait
if ($this->shouldDispatchEvent('otp_sending')) {
    event(new OtpSending($otpifiable, $code, $data));
}
```

## 🚀 Performance Optimization

### High Performance Setup
```env
OTPIFY_EVENTS_ENABLED=false
```
- No event overhead
- Best for high-traffic applications

### Balanced Setup
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=critical_only
```
- Only essential events
- Good performance with monitoring

### Full Monitoring Setup
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=all_enabled
```
- Complete event tracking
- Best for debugging and analytics

## 🛠️ Troubleshooting

### Events Not Firing
1. Check global status: `OTPIFY_EVENTS_ENABLED=true`
2. Verify preset: `OTPIFY_EVENTS_PRESET=all_enabled`
3. Check individual settings
4. Clear config cache: `php artisan config:clear`

### Performance Issues
1. Use `critical_only` preset
2. Disable non-essential events
3. Use async listeners for heavy operations

### Configuration Not Applied
1. Clear config cache: `php artisan config:clear`
2. Restart web server
3. Check environment file syntax

## 📝 Best Practices

### Production Environment
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=critical_only
```

### Development Environment
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=debug_mode
```

### Testing Environment
```env
OTPIFY_EVENTS_ENABLED=false
```

### Staging Environment
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=all_enabled
```

## 🔍 Monitoring

### Check Current Status
```bash
php artisan otpify:events status
```

### Programmatic Status Check
```php
$config = EventController::getConfiguration();
$status = EventController::getAllEventsStatus();

// Log current configuration
logger()->info('OTP Events Status', $status);
```

## 🎉 Examples

### Complete Setup Example

```php
// 1. Set up in .env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=critical_only

// 2. Override specific events
OTPIFY_EVENT_OTP_SENDING=false
OTPIFY_EVENT_OTP_VERIFIED=true

// 3. Use in code
use Bbim\Otpify\Helpers\EventController;

// Check if we should log OTP sending
if (EventController::isEventEnabled('otp_sending')) {
    logger()->info('OTP sending', ['user' => $user->id]);
}

// Dynamically enable debugging
if (app()->environment('local')) {
    EventController::setPreset('debug_mode');
}
```

### Event Listener Example

```php
// app/Listeners/OtpActivityLogger.php
class OtpActivityLogger
{
    public function handle($event): void
    {
        $eventType = class_basename($event);

        logger()->info("OTP Event: {$eventType}", [
            'timestamp' => now(),
            'event_data' => $event->toArray(),
        ]);
    }
}
```

This advanced event control system provides maximum flexibility while maintaining simplicity for common use cases.
