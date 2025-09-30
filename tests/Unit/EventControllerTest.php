<?php

namespace Bbim\Otpify\Tests\Unit;

use Bbim\Otpify\Helpers\EventController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset configuration before each test
        EventController::reset();
    }

    /** @test */
    public function it_can_enable_all_events()
    {
        EventController::enableAll();

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertTrue(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
        $this->assertTrue(EventController::isEventEnabled('otp_verifying'));
        $this->assertTrue(EventController::isEventEnabled('otp_verified'));
        $this->assertTrue(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_can_disable_all_events()
    {
        EventController::disableAll();

        $this->assertFalse(EventController::isGloballyEnabled());
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertFalse(EventController::isEventEnabled('otp_sent'));
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
        $this->assertFalse(EventController::isEventEnabled('otp_verified'));
        $this->assertFalse(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_can_enable_specific_event()
    {
        EventController::disableAll();
        EventController::enableEvent('otp_sent');

        $this->assertFalse(EventController::isGloballyEnabled());
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
    }

    /** @test */
    public function it_can_disable_specific_event()
    {
        EventController::enableAll();
        EventController::disableEvent('otp_sending');

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
    }

    /** @test */
    public function it_can_set_presets()
    {
        EventController::setPreset('critical_only');

        $this->assertEquals('critical_only', EventController::getCurrentPreset());
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
        $this->assertTrue(EventController::isEventEnabled('otp_verified'));
        $this->assertTrue(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_can_set_debug_mode_preset()
    {
        EventController::setPreset('debug_mode');

        $this->assertEquals('debug_mode', EventController::getCurrentPreset());
        $this->assertTrue(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
        $this->assertTrue(EventController::isEventEnabled('otp_verifying'));
        $this->assertTrue(EventController::isEventEnabled('otp_verified'));
        $this->assertTrue(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_can_set_all_disabled_preset()
    {
        EventController::setPreset('all_disabled');

        $this->assertEquals('all_disabled', EventController::getCurrentPreset());
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertFalse(EventController::isEventEnabled('otp_sent'));
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
        $this->assertFalse(EventController::isEventEnabled('otp_verified'));
        $this->assertFalse(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_throws_exception_for_invalid_preset()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid preset: invalid_preset');

        EventController::setPreset('invalid_preset');
    }

    /** @test */
    public function it_throws_exception_for_invalid_event()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid event: invalid_event');

        EventController::enableEvent('invalid_event');
    }

    /** @test */
    public function it_can_get_all_events_status()
    {
        EventController::setPreset('critical_only');

        $status = EventController::getAllEventsStatus();

        $this->assertIsArray($status);
        $this->assertArrayHasKey('otp_sending', $status);
        $this->assertArrayHasKey('otp_sent', $status);
        $this->assertArrayHasKey('otp_verifying', $status);
        $this->assertArrayHasKey('otp_verified', $status);
        $this->assertArrayHasKey('otp_verification_failed', $status);

        $this->assertFalse($status['otp_sending']);
        $this->assertTrue($status['otp_sent']);
        $this->assertFalse($status['otp_verifying']);
        $this->assertTrue($status['otp_verified']);
        $this->assertTrue($status['otp_verification_failed']);
    }

    /** @test */
    public function it_can_get_configuration()
    {
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending');

        $config = EventController::getConfiguration();

        $this->assertIsArray($config);
        $this->assertArrayHasKey('global_enabled', $config);
        $this->assertArrayHasKey('current_preset', $config);
        $this->assertArrayHasKey('individual_overrides', $config);
        $this->assertArrayHasKey('events_status', $config);
        $this->assertArrayHasKey('available_presets', $config);
        $this->assertArrayHasKey('available_events', $config);

        $this->assertEquals('critical_only', $config['current_preset']);
        $this->assertTrue($config['events_status']['otp_sending']); // Overridden
        $this->assertTrue($config['events_status']['otp_sent']); // From preset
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
            ]
        ]);

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('critical_only', EventController::getCurrentPreset());
        $this->assertTrue(EventController::isEventEnabled('otp_sending')); // Overridden
        $this->assertTrue(EventController::isEventEnabled('otp_verifying')); // Overridden
        $this->assertTrue(EventController::isEventEnabled('otp_sent')); // From preset
    }

    /** @test */
    public function it_can_toggle_event()
    {
        EventController::enableAll();

        // Toggle from enabled to disabled
        $newStatus = EventController::toggleEvent('otp_sending');
        $this->assertFalse($newStatus);
        $this->assertFalse(EventController::isEventEnabled('otp_sending'));

        // Toggle from disabled to enabled
        $newStatus = EventController::toggleEvent('otp_sending');
        $this->assertTrue($newStatus);
        $this->assertTrue(EventController::isEventEnabled('otp_sending'));
    }

    /** @test */
    public function it_can_enable_multiple_events()
    {
        EventController::disableAll();
        EventController::enableEvents(['otp_sent', 'otp_verified']);

        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
        $this->assertTrue(EventController::isEventEnabled('otp_verified'));
        $this->assertFalse(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_can_disable_multiple_events()
    {
        EventController::enableAll();
        EventController::disableEvents(['otp_sending', 'otp_verifying']);

        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
        $this->assertTrue(EventController::isEventEnabled('otp_verified'));
        $this->assertTrue(EventController::isEventEnabled('otp_verification_failed'));
    }

    /** @test */
    public function it_can_reset_configuration()
    {
        EventController::setPreset('all_disabled');
        EventController::enableEvent('otp_sending');

        EventController::reset();

        $this->assertTrue(EventController::isGloballyEnabled());
        $this->assertEquals('all_enabled', EventController::getCurrentPreset());
        $this->assertTrue(EventController::isEventEnabled('otp_sending'));
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
    }

    /** @test */
    public function individual_settings_override_preset_settings()
    {
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending');

        // otp_sending should be enabled (overridden) even though preset has it disabled
        $this->assertTrue(EventController::isEventEnabled('otp_sending'));

        // otp_sent should be enabled (from preset)
        $this->assertTrue(EventController::isEventEnabled('otp_sent'));

        // otp_verifying should be disabled (from preset)
        $this->assertFalse(EventController::isEventEnabled('otp_verifying'));
    }

    /** @test */
    public function it_returns_false_for_invalid_event_name()
    {
        $this->assertFalse(EventController::isEventEnabled('invalid_event'));
    }
}
