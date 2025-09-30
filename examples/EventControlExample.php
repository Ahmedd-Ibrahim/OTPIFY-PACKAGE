<?php

/**
 * OTP Events Control Examples
 *
 * This file demonstrates various ways to control OTP events
 * in the Otpify package.
 */

use Bbim\Otpify\Helpers\EventController;
use Bbim\Otpify\Facades\Otpify;

class EventControlExample
{
    /**
     * Example 1: Basic Event Control
     */
    public function basicControl()
    {
        // Enable all events
        EventController::enableAll();

        // Disable all events
        EventController::disableAll();

        // Enable specific event
        EventController::enableEvent('otp_sent');

        // Disable specific event
        EventController::disableEvent('otp_sending');

        // Check if event is enabled
        if (EventController::isEventEnabled('otp_verified')) {
            echo "OTP Verified event is enabled\n";
        }
    }

    /**
     * Example 2: Using Presets
     */
    public function presetControl()
    {
        // Set to critical events only
        EventController::setPreset('critical_only');

        // Set to debug mode
        EventController::setPreset('debug_mode');

        // Set to all disabled
        EventController::setPreset('all_disabled');

        // Get current preset
        $currentPreset = EventController::getCurrentPreset();
        echo "Current preset: {$currentPreset}\n";
    }

    /**
     * Example 3: Environment-Based Configuration
     */
    public function environmentBasedControl()
    {
        $environment = app()->environment();

        switch ($environment) {
            case 'production':
                // Production: Only critical events
                EventController::setPreset('critical_only');
                break;

            case 'staging':
                // Staging: All events for testing
                EventController::setPreset('all_enabled');
                break;

            case 'local':
            case 'development':
                // Development: Debug mode
                EventController::setPreset('debug_mode');
                break;

            case 'testing':
                // Testing: Disable all events
                EventController::setPreset('all_disabled');
                break;
        }
    }

    /**
     * Example 4: Dynamic Configuration
     */
    public function dynamicConfiguration()
    {
        // Get current configuration
        $config = EventController::getConfiguration();

        echo "Global enabled: " . ($config['global_enabled'] ? 'Yes' : 'No') . "\n";
        echo "Current preset: {$config['current_preset']}\n";
        echo "Events status:\n";

        foreach ($config['events_status'] as $event => $enabled) {
            echo "  {$event}: " . ($enabled ? 'Enabled' : 'Disabled') . "\n";
        }
    }

    /**
     * Example 5: Custom Configuration
     */
    public function customConfiguration()
    {
        // Apply custom configuration
        EventController::applyConfiguration([
            'enabled' => true,
            'preset' => 'critical_only',
            'individual' => [
                'otp_sending' => false,      // Disable sending events
                'otp_verified' => true,      // Enable verification events
                'otp_verification_failed' => true, // Enable failure events
            ]
        ]);
    }

    /**
     * Example 6: Conditional Event Handling
     */
    public function conditionalEventHandling()
    {
        // Check if we should log OTP activity
        if (EventController::isEventEnabled('otp_sent')) {
            // Set up logging
            $this->setupOtpLogging();
        }

        // Check if we should send notifications
        if (EventController::isEventEnabled('otp_verified')) {
            // Set up notifications
            $this->setupOtpNotifications();
        }
    }

    /**
     * Example 7: Performance Optimization
     */
    public function performanceOptimization()
    {
        // For high-traffic applications
        EventController::disableAll();

        // For balanced performance
        EventController::setPreset('critical_only');

        // For full monitoring
        EventController::setPreset('all_enabled');
    }

    /**
     * Example 8: Testing Scenarios
     */
    public function testingScenarios()
    {
        // Test with all events disabled
        EventController::setPreset('all_disabled');
        $this->runOtpTest();

        // Test with critical events only
        EventController::setPreset('critical_only');
        $this->runOtpTest();

        // Test with all events enabled
        EventController::setPreset('debug_mode');
        $this->runOtpTest();

        // Reset to default
        EventController::reset();
    }

    /**
     * Example 9: Event Status Monitoring
     */
    public function eventStatusMonitoring()
    {
        // Get all events status
        $status = EventController::getAllEventsStatus();

        // Log status for monitoring
        logger()->info('OTP Events Status', $status);

        // Check specific events
        $criticalEvents = ['otp_sent', 'otp_verified', 'otp_verification_failed'];

        foreach ($criticalEvents as $event) {
            if (!EventController::isEventEnabled($event)) {
                logger()->warning("Critical event {$event} is disabled");
            }
        }
    }

    /**
     * Example 10: Runtime Event Toggle
     */
    public function runtimeEventToggle()
    {
        // Toggle specific event
        $newStatus = EventController::toggleEvent('otp_sending');
        echo "OTP Sending event is now: " . ($newStatus ? 'Enabled' : 'Disabled') . "\n";

        // Enable multiple events
        EventController::enableEvents(['otp_sent', 'otp_verified']);

        // Disable multiple events
        EventController::disableEvents(['otp_sending', 'otp_verifying']);
    }

    /**
     * Example 11: Integration with OTP Usage
     */
    public function otpUsageWithEventControl()
    {
        // Set appropriate preset based on environment
        $this->environmentBasedControl();

        // Send OTP (events will be controlled automatically)
        $otpCode = Otpify::driver('email')->send(request(), $user);

        // Verify OTP (events will be controlled automatically)
        $isValid = Otpify::driver('email')->verify(request(), $otpCode->id, '123456');

        // Check if verification was successful and events were fired
        if ($isValid && EventController::isEventEnabled('otp_verified')) {
            echo "OTP verified successfully and event was fired\n";
        }
    }

    /**
     * Example 12: Custom Event Listener with Control
     */
    public function customEventListenerWithControl()
    {
        // Only set up listeners if events are enabled
        if (EventController::isGloballyEnabled()) {
            // Register event listeners
            Event::listen(\Bbim\Otpify\Events\OtpSent::class, function ($event) {
                if (EventController::isEventEnabled('otp_sent')) {
                    // Handle OTP sent event
                    $this->handleOtpSent($event);
                }
            });

            Event::listen(\Bbim\Otpify\Events\OtpVerified::class, function ($event) {
                if (EventController::isEventEnabled('otp_verified')) {
                    // Handle OTP verified event
                    $this->handleOtpVerified($event);
                }
            });
        }
    }

    // Helper methods
    private function setupOtpLogging()
    {
        // Setup logging configuration
        echo "Setting up OTP logging\n";
    }

    private function setupOtpNotifications()
    {
        // Setup notification configuration
        echo "Setting up OTP notifications\n";
    }

    private function runOtpTest()
    {
        // Run OTP test
        echo "Running OTP test\n";
    }

    private function handleOtpSent($event)
    {
        // Handle OTP sent event
        echo "Handling OTP sent event\n";
    }

    private function handleOtpVerified($event)
    {
        // Handle OTP verified event
        echo "Handling OTP verified event\n";
    }
}

// Usage examples
$example = new EventControlExample();

// Run examples
$example->basicControl();
$example->presetControl();
$example->environmentBasedControl();
$example->dynamicConfiguration();
$example->customConfiguration();
$example->conditionalEventHandling();
$example->performanceOptimization();
$example->testingScenarios();
$example->eventStatusMonitoring();
$example->runtimeEventToggle();
$example->otpUsageWithEventControl();
$example->customEventListenerWithControl();
