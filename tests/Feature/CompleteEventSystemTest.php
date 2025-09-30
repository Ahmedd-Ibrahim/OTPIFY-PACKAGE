<?php

namespace Bbim\Otpify\Tests\Feature;

use Bbim\Otpify\Drivers\EmailDriver;
use Bbim\Otpify\Events\OtpSending;
use Bbim\Otpify\Events\OtpSent;
use Bbim\Otpify\Events\OtpVerifying;
use Bbim\Otpify\Events\OtpVerified;
use Bbim\Otpify\Events\OtpVerificationFailed;
use Bbim\Otpify\Helpers\EventController;
use Bbim\Otpify\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;

class CompleteEventSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset configuration before each test
        EventController::reset();

        // Fake events
        Event::fake();
    }

    /** @test */
    public function it_works_with_all_events_enabled()
    {
        EventController::setPreset('all_enabled');

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('all_enabled', EventController::getCurrentPreset());

        $status = EventController::getAllEventsStatus();
        $this->assertTrue($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertTrue($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertTrue($status['otp_verification_failed']);
    }

    /** @test */
    public function it_works_with_all_events_disabled()
    {
        EventController::setPreset('all_disabled');

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('all_disabled', EventController::getCurrentPreset());

        $status = EventController::getAllEventsStatus();
        $this->assertFalse($status['otp_sending']);
        $this->assertFalse($status['otp_sent']);
        $this->assertFalse($status['otp_verifying']);
        $this->assertFalse($status['otp_verified']);
        $this->assertFalse($status['otp_verification_failed']);
    }

    /** @test */
    public function it_works_with_critical_only_preset()
    {
        EventController::setPreset('critical_only');

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('critical_only', EventController::getCurrentPreset());

        $status = EventController::getAllEventsStatus();
        $this->assertFalse($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertFalse($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertTrue($status['otp_verification_failed']);
    }

    /** @test */
    public function it_works_with_debug_mode_preset()
    {
        EventController::setPreset('debug_mode');

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('debug_mode', EventController::getCurrentPreset());

        $status = EventController::getAllEventsStatus();
        $this->assertTrue($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertTrue($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertTrue($status['otp_verification_failed']);
    }

    /** @test */
    public function it_respects_individual_overrides()
    {
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending');
        EventController::disableEvent('otp_verified');

        $status = EventController::getAllEventsStatus();
        $this->assertTrue($status['otp_sending']); // Overridden to enabled
        $this->assertTrue($status['otp_sent']); // From preset
        $this->assertFalse($status['otp_verifying']); // From preset
        $this->assertFalse($status['otp_verified']); // Overridden to disabled
        $this->assertTrue($status['otp_verification_failed']); // From preset
    }

    /** @test */
    public function it_works_with_global_disable()
    {
        EventController::setPreset('all_enabled');
        EventController::disableAll();

        $this->assertFalse(EventController::isGloballyEnabled());

        $status = EventController::getAllEventsStatus();
        $this->assertFalse($status['otp_sending']);
        $this->assertFalse($status['otp_sent']);
        $this->assertFalse($status['otp_verifying']);
        $this->assertFalse($status['otp_verified']);
        $this->assertFalse($status['otp_verification_failed']);
    }

    /** @test */
    public function it_can_toggle_events()
    {
        EventController::setPreset('all_enabled');

        // Toggle otp_sending from enabled to disabled
        $newStatus = EventController::toggleEvent('otp_sending');
        $this->assertFalse($newStatus);
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));

        // Toggle otp_sending from disabled to enabled
        $newStatus = EventController::toggleEvent('otp_sending');
        $this->assertTrue($newStatus);
        $this->assertTrue(EventController::isEventEnabled('otp_sending'));
    }

    /** @test */
    public function it_can_enable_multiple_events()
    {
        EventController::setPreset('all_disabled');
        EventController::enableEvents(['otp_sent', 'otp_verified']);

        $status = EventController::getAllEventsStatus();
        $this->assertFalse($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertFalse($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertFalse($status['otp_verification_failed']);
    }

    /** @test */
    public function it_can_disable_multiple_events()
    {
        EventController::setPreset('all_enabled');
        EventController::disableEvents(['otp_sending', 'otp_verifying']);

        $status = EventController::getAllEventsStatus();
        $this->assertFalse($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertFalse($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertTrue($status['otp_verification_failed']);
    }

    /** @test */
    public function it_can_apply_custom_configuration()
    {
        EventController::applyConfiguration([
            'enabled' => true,
            'preset' => 'critical_only',
            'individual' => [
                'otp_sending' => true,
                'otp_verifying' => true,
                'otp_verified' => false,
            ]
        ]);

        $config = EventController::getConfiguration();
        $this->assertTrue($config['global_enabled']);
        $this->assertEquals('critical_only', $config['current_preset']);

        $status = EventController::getAllEventsStatus();
        $this->assertTrue($status['otp_sending']); // Overridden
        $this->assertTrue($status['otp_sent']); // From preset
        $this->assertTrue($status['otp_verifying']); // Overridden
        $this->assertFalse($status['otp_verified']); // Overridden
        $this->assertTrue($status['otp_verification_failed']); // From preset
    }

    /** @test */
    public function it_can_reset_configuration()
    {
        EventController::setPreset('all_disabled');
        EventController::enableEvent('otp_sending');
        EventController::disableAll();

        EventController::reset();

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('all_enabled', EventController::getCurrentPreset());

        $status = EventController::getAllEventsStatus();
        $this->assertTrue($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertTrue($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertTrue($status['otp_verification_failed']);
    }

    /** @test */
    public function it_handles_invalid_events_gracefully()
    {
        $this->assertFalse(EventController::isEventEnabled('invalid_event'));

        $this->expectException(\InvalidArgumentException::class);
        EventController::enableEvent('invalid_event');
    }

    /** @test */
    public function it_handles_invalid_presets_gracefully()
    {
        $this->expectException(\InvalidArgumentException::class);
        EventController::setPreset('invalid_preset');
    }

    /** @test */
    public function it_provides_comprehensive_configuration_info()
    {
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending');

        $config = EventController::getConfiguration();

        $this->assertArrayHasKey('global_enabled', $config);
        $this->assertArrayHasKey('current_preset', $config);
        $this->assertArrayHasKey('individual_overrides', $config);
        $this->assertArrayHasKey('events_status', $config);
        $this->assertArrayHasKey('available_presets', $config);
        $this->assertArrayHasKey('available_events', $config);

        $this->assertIsArray($config['available_presets']);
        $this->assertIsArray($config['available_events']);
        $this->assertIsArray($config['events_status']);
        $this->assertIsArray($config['individual_overrides']);

        $this->assertContains('all_enabled', $config['available_presets']);
        $this->assertContains('critical_only', $config['available_presets']);
        $this->assertContains('otp_sending', $config['available_events']);
        $this->assertContains('otp_sent', $config['available_events']);
    }

    /** @test */
    public function it_works_with_environment_variables()
    {
        // Test that environment variables are respected
        config(['otpify.events.enabled' => false]);
        config(['otpify.events.preset' => 'all_disabled']);
        config(['otpify.events.individual' => ['otp_sent' => true]]);

        $this->assertFalse(EventController::isGloballyEnabled());
        $this->assertEquals('all_disabled', EventController::getCurrentPreset());
        $this->assertFalse(EventController::isEventEnabled('otp_sent')); // Global disable overrides individual
    }

    /** @test */
    public function it_works_with_mixed_configuration()
    {
        // Test complex configuration scenario
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending');
        EventController::disableEvent('otp_verified');

        $status = EventController::getAllEventsStatus();

        // Should reflect the mixed configuration
        $this->assertTrue($status['otp_sending']); // Individual override
        $this->assertTrue($status['otp_sent']); // Preset
        $this->assertFalse($status['otp_verifying']); // Preset
        $this->assertFalse($status['otp_verified']); // Individual override
        $this->assertTrue($status['otp_verification_failed']); // Preset

        // Configuration should show the overrides
        $config = EventController::getConfiguration();
        $this->assertArrayHasKey('otp_sending', $config['individual_overrides']);
        $this->assertArrayHasKey('otp_verified', $config['individual_overrides']);
        $this->assertTrue($config['individual_overrides']['otp_sending']);
        $this->assertFalse($config['individual_overrides']['otp_verified']);
    }
}
