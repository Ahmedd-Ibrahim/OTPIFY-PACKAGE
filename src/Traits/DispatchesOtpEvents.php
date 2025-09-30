<?php

namespace Bbim\Otpify\Traits;

use Bbim\Otpify\Events\OtpSending;
use Bbim\Otpify\Events\OtpSent;
use Bbim\Otpify\Events\OtpVerifying;
use Bbim\Otpify\Events\OtpVerified;
use Bbim\Otpify\Events\OtpVerificationFailed;

trait DispatchesOtpEvents
{
    /**
     * Dispatch OtpSending event if enabled.
     */
    protected function dispatchOtpSending($otpifiable, string $code, array $data = []): void
    {
        if ($this->shouldDispatchEvent('otp_sending')) {
            event(new OtpSending($otpifiable, $code, $data));
        }
    }

    /**
     * Dispatch OtpSent event if enabled.
     */
    protected function dispatchOtpSent($otpifiable, $otpifyCode): void
    {
        if ($this->shouldDispatchEvent('otp_sent')) {
            event(new OtpSent($otpifiable, $otpifyCode));
        }
    }

    /**
     * Dispatch OtpVerifying event if enabled.
     */
    protected function dispatchOtpVerifying($otpifyCode, string $code): void
    {
        if ($this->shouldDispatchEvent('otp_verifying')) {
            event(new OtpVerifying($otpifyCode, $code));
        }
    }

    /**
     * Dispatch OtpVerified event if enabled.
     */
    protected function dispatchOtpVerified($otpifyCode): void
    {
        if ($this->shouldDispatchEvent('otp_verified')) {
            event(new OtpVerified($otpifyCode));
        }
    }

    /**
     * Dispatch OtpVerificationFailed event if enabled.
     */
    protected function dispatchOtpVerificationFailed($otpifyCode, string $code, $exception): void
    {
        if ($this->shouldDispatchEvent('otp_verification_failed')) {
            event(new OtpVerificationFailed($otpifyCode, $code, $exception));
        }
    }

    /**
     * Check if a specific event should be dispatched.
     */
    protected function shouldDispatchEvent(string $eventName): bool
    {
        // Check if events are globally enabled
        if (!config('otpify.events.enabled', true)) {
            return false;
        }

        // Get current preset
        $preset = config('otpify.events.preset', 'all_enabled');
        $presets = config('otpify.events.presets', []);

        // Check if preset exists and get its settings
        $presetSettings = $presets[$preset] ?? [];

        // Check individual settings first (overrides preset)
        $individualSettings = config('otpify.events.individual', []);

        // Priority: individual settings > preset settings > default true
        if (isset($individualSettings[$eventName])) {
            return $individualSettings[$eventName];
        }

        if (isset($presetSettings[$eventName])) {
            return $presetSettings[$eventName];
        }

        // Default to true if not specified
        return true;
    }

    /**
     * Get current event configuration status.
     */
    protected function getEventConfiguration(): array
    {
        $preset = config('otpify.events.preset', 'all_enabled');
        $presets = config('otpify.events.presets', []);
        $individual = config('otpify.events.individual', []);

        $events = [
            'otp_sending',
            'otp_sent',
            'otp_verifying',
            'otp_verified',
            'otp_verification_failed'
        ];

        $status = [];
        foreach ($events as $event) {
            $status[$event] = $this->shouldDispatchEvent($event);
        }

        return [
            'global_enabled' => config('otpify.events.enabled', true),
            'preset' => $preset,
            'individual_overrides' => $individual,
            'event_status' => $status,
        ];
    }

    /**
     * Enable all events.
     */
    protected function enableAllEvents(): void
    {
        config(['otpify.events.enabled' => true]);
        config(['otpify.events.preset' => 'all_enabled']);
    }

    /**
     * Disable all events.
     */
    protected function disableAllEvents(): void
    {
        config(['otpify.events.enabled' => false]);
    }

    /**
     * Set events preset.
     */
    protected function setEventsPreset(string $preset): void
    {
        config(['otpify.events.preset' => $preset]);
    }

    /**
     * Enable specific event.
     */
    protected function enableEvent(string $eventName): void
    {
        $individual = config('otpify.events.individual', []);
        $individual[$eventName] = true;
        config(['otpify.events.individual' => $individual]);
    }

    /**
     * Disable specific event.
     */
    protected function disableEvent(string $eventName): void
    {
        $individual = config('otpify.events.individual', []);
        $individual[$eventName] = false;
        config(['otpify.events.individual' => $individual]);
    }
}
