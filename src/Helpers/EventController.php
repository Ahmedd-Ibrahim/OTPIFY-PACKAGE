<?php

namespace Bbim\Otpify\Helpers;

class EventController
{
    /**
     * Available event names.
     */
    const EVENTS = [
        'otp_sending',
        'otp_sent',
        'otp_verifying',
        'otp_verified',
        'otp_verification_failed',
    ];

    /**
     * Available presets.
     */
    const PRESETS = [
        'all_enabled',
        'all_disabled',
        'critical_only',
        'debug_mode',
    ];

    /**
     * Enable all events globally.
     */
    public static function enableAll(): void
    {
        config(['otpify.events.enabled' => true]);
    }

    /**
     * Disable all events globally.
     */
    public static function disableAll(): void
    {
        config(['otpify.events.enabled' => false]);
    }

    /**
     * Check if events are globally enabled.
     */
    public static function isGloballyEnabled(): bool
    {
        return config('otpify.events.enabled', true);
    }

    /**
     * Set events preset.
     */
    public static function setPreset(string $preset): void
    {
        if (!in_array($preset, self::PRESETS)) {
            throw new \InvalidArgumentException("Invalid preset: {$preset}. Available presets: " . implode(', ', self::PRESETS));
        }

        config(['otpify.events.preset' => $preset]);
    }

    /**
     * Get current preset.
     */
    public static function getCurrentPreset(): string
    {
        return config('otpify.events.preset', 'all_enabled');
    }

    /**
     * Enable specific event.
     */
    public static function enableEvent(string $eventName): void
    {
        if (!in_array($eventName, self::EVENTS)) {
            throw new \InvalidArgumentException("Invalid event: {$eventName}. Available events: " . implode(', ', self::EVENTS));
        }

        $individual = config('otpify.events.individual', []);
        $individual[$eventName] = true;
        config(['otpify.events.individual' => $individual]);
    }

    /**
     * Disable specific event.
     */
    public static function disableEvent(string $eventName): void
    {
        if (!in_array($eventName, self::EVENTS)) {
            throw new \InvalidArgumentException("Invalid event: {$eventName}. Available events: " . implode(', ', self::EVENTS));
        }

        $individual = config('otpify.events.individual', []);
        $individual[$eventName] = false;
        config(['otpify.events.individual' => $individual]);
    }

    /**
     * Check if specific event is enabled.
     */
    public static function isEventEnabled(string $eventName): bool
    {
        if (!in_array($eventName, self::EVENTS)) {
            return false;
        }

        // Check global status first
        if (!self::isGloballyEnabled()) {
            return false;
        }

        // Check individual settings
        $individual = config('otpify.events.individual', []);
        if (isset($individual[$eventName])) {
            return $individual[$eventName];
        }

        // Check preset settings
        $preset = config('otpify.events.preset', 'all_enabled');
        $presets = config('otpify.events.presets', []);
        $presetSettings = $presets[$preset] ?? [];

        return $presetSettings[$eventName] ?? true;
    }

    /**
     * Get status of all events.
     */
    public static function getAllEventsStatus(): array
    {
        $status = [];
        foreach (self::EVENTS as $event) {
            $status[$event] = self::isEventEnabled($event);
        }
        return $status;
    }

    /**
     * Reset to default configuration.
     */
    public static function reset(): void
    {
        config(['otpify.events.enabled' => true]);
        config(['otpify.events.preset' => 'all_enabled']);
        config(['otpify.events.individual' => []]);
    }

    /**
     * Get current configuration summary.
     */
    public static function getConfiguration(): array
    {
        return [
            'global_enabled' => self::isGloballyEnabled(),
            'current_preset' => self::getCurrentPreset(),
            'individual_overrides' => config('otpify.events.individual', []),
            'events_status' => self::getAllEventsStatus(),
            'available_presets' => self::PRESETS,
            'available_events' => self::EVENTS,
        ];
    }

    /**
     * Enable multiple events at once.
     */
    public static function enableEvents(array $eventNames): void
    {
        foreach ($eventNames as $eventName) {
            self::enableEvent($eventName);
        }
    }

    /**
     * Disable multiple events at once.
     */
    public static function disableEvents(array $eventNames): void
    {
        foreach ($eventNames as $eventName) {
            self::disableEvent($eventName);
        }
    }

    /**
     * Toggle specific event.
     */
    public static function toggleEvent(string $eventName): bool
    {
        $currentStatus = self::isEventEnabled($eventName);

        if ($currentStatus) {
            self::disableEvent($eventName);
        } else {
            self::enableEvent($eventName);
        }

        return !$currentStatus;
    }

    /**
     * Apply custom configuration.
     */
    public static function applyConfiguration(array $config): void
    {
        if (isset($config['enabled'])) {
            config(['otpify.events.enabled' => (bool) $config['enabled']]);
        }

        if (isset($config['preset'])) {
            self::setPreset($config['preset']);
        }

        if (isset($config['individual']) && is_array($config['individual'])) {
            config(['otpify.events.individual' => $config['individual']]);
        }
    }
}
