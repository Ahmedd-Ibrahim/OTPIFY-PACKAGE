# 📚 Examples Directory

This directory contains practical examples for using the Otpify package features.

## Files

### EventControlExample.php
Comprehensive examples demonstrating the advanced event control system:

- Basic event control (enable/disable)
- Preset management
- Environment-based configuration
- Dynamic configuration
- Custom configuration
- Conditional event handling
- Performance optimization
- Testing scenarios
- Event status monitoring
- Runtime event toggling
- OTP usage with event control
- Custom event listeners with control

## Usage

```php
// Include the example file
require_once 'EventControlExample.php';

// Create instance
$example = new EventControlExample();

// Run specific examples
$example->basicControl();
$example->presetControl();
$example->environmentBasedControl();
```

## Command Line Examples

```bash
# Show current events status
php artisan otpify:events status

# Enable all events
php artisan otpify:events enable --all

# Disable all events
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

## Environment Configuration Examples

### Production
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=critical_only
```

### Development
```env
OTPIFY_EVENTS_ENABLED=true
OTPIFY_EVENTS_PRESET=debug_mode
```

### Testing
```env
OTPIFY_EVENTS_ENABLED=false
```

### High Performance
```env
OTPIFY_EVENTS_ENABLED=false
```

## More Examples

For more detailed examples and documentation, see:
- [ADVANCED_EVENTS_CONTROL.md](../ADVANCED_EVENTS_CONTROL.md)
- [EVENTS_CONFIGURATION.md](../EVENTS_CONFIGURATION.md)
- [README.md](../README.md)
