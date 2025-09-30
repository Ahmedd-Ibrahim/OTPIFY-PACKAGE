<?php

namespace Bbim\Otpify\Tests\Feature;

use Bbim\Otpify\Helpers\EventController;
use Bbim\Otpify\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ArtisanCommandIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset configuration before each test
        EventController::reset();
    }

    /** @test */
    public function it_can_run_all_command_actions()
    {
        // Test status command
        $this->artisan('otpify:events', ['action' => 'status'])
            ->assertExitCode(0);

        // Test enable all
        $this->artisan('otpify:events', [
            'action' => 'enable',
            '--all' => true
        ])->assertExitCode(0);

        $this->assertTrue(EventController::isGloballyEnabled());

        // Test disable all
        $this->artisan('otpify:events', [
            'action' => 'disable',
            '--all' => true
        ])->assertExitCode(0);

        $this->assertFalse(EventController::isGloballyEnabled());

        // Test enable specific event
        $this->artisan('otpify:events', [
            'action' => 'enable',
            '--event' => 'otp_sent'
        ])->assertExitCode(0);

        $this->assertTrue(EventController::isEventEnabled('otp_sent'));

        // Test disable specific event
        $this->artisan('otpify:events', [
            'action' => 'disable',
            '--event' => 'otp_sent'
        ])->assertExitCode(0);

        $this->assertFalse(EventController::isEventEnabled('otp_sent'));

        // Test preset
        $this->artisan('otpify:events', [
            'action' => 'preset',
            '--preset' => 'critical_only'
        ])->assertExitCode(0);

        $this->assertEquals('critical_only', EventController::getCurrentPreset());

        // Test reset
        $this->artisan('otpify:events', ['action' => 'reset'])
            ->assertExitCode(0);

        $this->assertEquals('all_enabled', EventController::getCurrentPreset());
    }

    /** @test */
    public function it_handles_invalid_commands_gracefully()
    {
        // Test invalid action
        $this->artisan('otpify:events', ['action' => 'invalid'])
            ->expectsOutput('Invalid action: invalid')
            ->assertExitCode(1);

        // Test enable without event or all
        $this->artisan('otpify:events', ['action' => 'enable'])
            ->expectsOutput('Please specify --event or use --all')
            ->assertExitCode(1);

        // Test disable without event or all
        $this->artisan('otpify:events', ['action' => 'disable'])
            ->expectsOutput('Please specify --event or use --all')
            ->assertExitCode(1);

        // Test preset without preset
        $this->artisan('otpify:events', ['action' => 'preset'])
            ->expectsOutput('Please specify --preset')
            ->assertExitCode(1);

        // Test invalid event
        $this->artisan('otpify:events', [
            'action' => 'enable',
            '--event' => 'invalid_event'
        ])->expectsOutput('Invalid event: invalid_event. Available events: otp_sending, otp_sent, otp_verifying, otp_verified, otp_verification_failed')
            ->assertExitCode(1);

        // Test invalid preset
        $this->artisan('otpify:events', [
            'action' => 'preset',
            '--preset' => 'invalid_preset'
        ])->expectsOutput('Invalid preset: invalid_preset. Available presets: all_enabled, all_disabled, critical_only, debug_mode')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_help_for_invalid_actions()
    {
        $this->artisan('otpify:events', ['action' => 'invalid'])
            ->expectsOutput('Available actions:')
            ->expectsOutput('  status  - Show current events status')
            ->expectsOutput('  enable  - Enable events (use --event or --all)')
            ->expectsOutput('  disable - Disable events (use --event or --all)')
            ->expectsOutput('  preset  - Set preset (use --preset)')
            ->expectsOutput('  reset   - Reset to default configuration')
            ->expectsOutput('')
            ->expectsOutput('Examples:')
            ->expectsOutput('  php artisan otpify:events status')
            ->expectsOutput('  php artisan otpify:events enable --event otp_sent')
            ->expectsOutput('  php artisan otpify:events disable --all')
            ->expectsOutput('  php artisan otpify:events preset --preset critical_only')
            ->expectsOutput('  php artisan otpify:events reset')
            ->assertExitCode(1);
    }

    /** @test */
    public function it_shows_correct_status_information()
    {
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending');

        $this->artisan('otpify:events', ['action' => 'status'])
            ->expectsOutput('OTP Events Configuration:')
            ->expectsOutput('')
            ->expectsOutput('Global Status: Enabled')
            ->expectsOutput('Current Preset: critical_only')
            ->expectsOutput('')
            ->expectsOutput('Events Status:')
            ->expectsOutput('| Event | Status |')
            ->expectsOutput('|-------|--------|')
            ->expectsOutput('| otp_sending | Enabled |')
            ->expectsOutput('| otp_sent | Enabled |')
            ->expectsOutput('| otp_verifying | Disabled |')
            ->expectsOutput('| otp_verified | Enabled |')
            ->expectsOutput('| otp_verification_failed | Enabled |')
            ->expectsOutput('')
            ->expectsOutput('Individual Overrides:')
            ->expectsOutput('  otp_sending: Enabled')
            ->expectsOutput('')
            ->expectsOutput('Available Presets: all_enabled, all_disabled, critical_only, debug_mode')
            ->expectsOutput('Available Events: otp_sending, otp_sent, otp_verifying, otp_verified, otp_verification_failed')
            ->assertExitCode(0);
    }

    /** @test */
    public function it_works_with_all_presets()
    {
        $presets = ['all_enabled', 'all_disabled', 'critical_only', 'debug_mode'];

        foreach ($presets as $preset) {
            $this->artisan('otpify:events', [
                'action' => 'preset',
                '--preset' => $preset
            ])->assertExitCode(0);

            $this->assertEquals($preset, EventController::getCurrentPreset());
        }
    }

    /** @test */
    public function it_works_with_all_events()
    {
        $events = ['otp_sending', 'otp_sent', 'otp_verifying', 'otp_verified', 'otp_verification_failed'];

        foreach ($events as $event) {
            // Enable event
            $this->artisan('otpify:events', [
                'action' => 'enable',
                '--event' => $event
            ])->assertExitCode(0);

            $this->assertTrue(EventController::isEventEnabled($event));

            // Disable event
            $this->artisan('otpify:events', [
                'action' => 'disable',
                '--event' => $event
            ])->assertExitCode(0);

            $this->assertFalse(EventController::isEventEnabled($event));
        }
    }
}
