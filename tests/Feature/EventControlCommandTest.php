<?php

namespace Bbim\Otpify\Tests\Feature;

use Bbim\Otpify\Helpers\EventController;
use Bbim\Otpify\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EventControlCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset configuration before each test
        EventController::reset();
    }

    /** @test */
    public function it_can_show_events_status()
    {
        EventController::setPreset('critical_only');

        $this->artisan('otpify:events', ['action' => 'status'])
            ->expectsOutput('OTP Events Configuration:')
            ->expectsOutput('Global Status: Enabled')
            ->expectsOutput('Current Preset: critical_only')
            ->expectsOutput('Events Status:')
            ->assertExitCode(0);
    }

    /** @test */
    public function it_can_enable_all_events()
    {
        EventController::disableAll();

        $this->artisan('otpify:events', [
            'action' => 'enable',
            '--all' => true
        ])
            ->expectsOutput('All events enabled globally.')
            ->assertExitCode(0);

        $this->assertTrue(EventController::isGloballyEnabled());
    }

    /** @test */
    public function it_can_disable_all_events()
    {
        EventController::enableAll();

        $this->artisan('otpify:events', [
            'action' => 'disable',
            '--all' => true
        ])
            ->expectsOutput('All events disabled globally.')
            ->assertExitCode(0);

        $this->assertFalse(EventController::isGloballyEnabled());
    }

    /** @test */
    public function it_can_enable_specific_event()
    {
        EventController::disableAll();

        $this->artisan('otpify:events', [
            'action' => 'enable',
            '--event' => 'otp_sent'
        ])
            ->expectsOutput("Event 'otp_sent' enabled.")
            ->assertExitCode(0);

        $this->assertTrue(EventController::isEventEnabled('otp_sent'));
    }

    /** @test */
    public function it_can_disable_specific_event()
    {
        EventController::enableAll();

        $this->artisan('otpify:events', [
            'action' => 'disable',
            '--event' => 'otp_sending'
        ])
            ->expectsOutput("Event 'otp_sending' disabled.")
            ->assertExitCode(0);

        $this->assertFalse(EventController::isEventEnabled('otp_sending'));
    }

    /** @test */
    public function it_can_set_preset()
    {
        $this->artisan('otpify:events', [
            'action' => 'preset',
            '--preset' => 'critical_only'
        ])
            ->expectsOutput("Preset 'critical_only' applied.")
            ->assertExitCode(0);

        $this->assertEquals('critical_only', EventController::getCurrentPreset());
    }

    /** @test */
    public function it_can_reset_configuration()
    {
        EventController::setPreset('all_disabled');
        EventController::enableEvent('otp_sending');

        $this->artisan('otpify:events', ['action' => 'reset'])
            ->expectsOutput('Events configuration reset to defaults.')
            ->assertExitCode(0);

        $this->assertEquals('all_enabled', EventController::getCurrentPreset());
        $this->assertTrue(EventController::isGloballyEnabled());
    }

    /** @test */
    public function it_shows_error_for_invalid_action()
    {
        $this->artisan('otpify:events', ['action' => 'invalid'])
            ->expectsOutput('Invalid action: invalid')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_error_when_event_not_specified()
    {
        $this->artisan('otpify:events', ['action' => 'enable'])
            ->expectsOutput('Please specify --event or use --all')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_error_when_preset_not_specified()
    {
        $this->artisan('otpify:events', ['action' => 'preset'])
            ->expectsOutput('Please specify --preset')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_error_for_invalid_event()
    {
        $this->artisan('otpify:events', [
            'action' => 'enable',
            '--event' => 'invalid_event'
        ])
            ->expectsOutput('Invalid event: invalid_event. Available events: otp_sending, otp_sent, otp_verifying, otp_verified, otp_verification_failed')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_error_for_invalid_preset()
    {
        $this->artisan('otpify:events', [
            'action' => 'preset',
            '--preset' => 'invalid_preset'
        ])
            ->expectsOutput('Invalid preset: invalid_preset. Available presets: all_enabled, all_disabled, critical_only, debug_mode')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_help_for_invalid_action()
    {
        $this->artisan('otpify:events', ['action' => 'invalid'])
            ->expectsOutput('Available actions:')
            ->expectsOutput('  status  - Show current events status')
            ->expectsOutput('  enable  - Enable events (use --event or --all)')
            ->expectsOutput('  disable - Disable events (use --event or --all)')
            ->expectsOutput('  preset  - Set preset (use --preset)')
            ->expectsOutput('  reset   - Reset to default configuration')
            ->assertExitCode(1);
    }
}
