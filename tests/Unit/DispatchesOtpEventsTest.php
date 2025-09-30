<?php

namespace Bbim\Otpify\Tests\Unit;

use Bbim\Otpify\Events\OtpSending;
use Bbim\Otpify\Events\OtpSent;
use Bbim\Otpify\Events\OtpVerifying;
use Bbim\Otpify\Events\OtpVerified;
use Bbim\Otpify\Events\OtpVerificationFailed;
use Bbim\Otpify\Helpers\EventController;
use Bbim\Otpify\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

class DispatchesOtpEventsTest extends TestCase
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
    public function it_dispatches_otp_sending_event_when_enabled()
    {
        EventController::enableEvent('otp_sending');

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();

        $driver->dispatchOtpSending($otpifiable, '123456', ['test' => 'data']);

        Event::assertDispatched(OtpSending::class, function ($event) use ($otpifiable) {
            return $event->otpifiable === $otpifiable
                && $event->code === '123456'
                && $event->data === ['test' => 'data'];
        });
    }

    /** @test */
    public function it_does_not_dispatch_otp_sending_event_when_disabled()
    {
        EventController::disableEvent('otp_sending');

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();

        $driver->dispatchOtpSending($otpifiable, '123456', ['test' => 'data']);

        Event::assertNotDispatched(OtpSending::class);
    }

    /** @test */
    public function it_dispatches_otp_sent_event_when_enabled()
    {
        EventController::enableEvent('otp_sent');

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();
        $otpifyCode = new TestOtpifyCode();

        $driver->dispatchOtpSent($otpifiable, $otpifyCode);

        Event::assertDispatched(OtpSent::class, function ($event) use ($otpifiable, $otpifyCode) {
            return $event->otpifiable === $otpifiable
                && $event->otpifyCode === $otpifyCode;
        });
    }

    /** @test */
    public function it_does_not_dispatch_otp_sent_event_when_disabled()
    {
        EventController::disableEvent('otp_sent');

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();
        $otpifyCode = new TestOtpifyCode();

        $driver->dispatchOtpSent($otpifiable, $otpifyCode);

        Event::assertNotDispatched(OtpSent::class);
    }

    /** @test */
    public function it_dispatches_otp_verifying_event_when_enabled()
    {
        EventController::enableEvent('otp_verifying');

        $driver = new TestDriver();
        $otpifyCode = new TestOtpifyCode();

        $driver->dispatchOtpVerifying($otpifyCode, '123456');

        Event::assertDispatched(OtpVerifying::class, function ($event) use ($otpifyCode) {
            return $event->otpifyCode === $otpifyCode
                && $event->code === '123456';
        });
    }

    /** @test */
    public function it_does_not_dispatch_otp_verifying_event_when_disabled()
    {
        EventController::disableEvent('otp_verifying');

        $driver = new TestDriver();
        $otpifyCode = new TestOtpifyCode();

        $driver->dispatchOtpVerifying($otpifyCode, '123456');

        Event::assertNotDispatched(OtpVerifying::class);
    }

    /** @test */
    public function it_dispatches_otp_verified_event_when_enabled()
    {
        EventController::enableEvent('otp_verified');

        $driver = new TestDriver();
        $otpifyCode = new TestOtpifyCode();

        $driver->dispatchOtpVerified($otpifyCode);

        Event::assertDispatched(OtpVerified::class, function ($event) use ($otpifyCode) {
            return $event->otpifyCode === $otpifyCode;
        });
    }

    /** @test */
    public function it_does_not_dispatch_otp_verified_event_when_disabled()
    {
        EventController::disableEvent('otp_verified');

        $driver = new TestDriver();
        $otpifyCode = new TestOtpifyCode();

        $driver->dispatchOtpVerified($otpifyCode);

        Event::assertNotDispatched(OtpVerified::class);
    }

    /** @test */
    public function it_dispatches_otp_verification_failed_event_when_enabled()
    {
        EventController::enableEvent('otp_verification_failed');

        $driver = new TestDriver();
        $otpifyCode = new TestOtpifyCode();
        $exception = new \Exception('Test exception');

        $driver->dispatchOtpVerificationFailed($otpifyCode, '123456', $exception);

        Event::assertDispatched(OtpVerificationFailed::class, function ($event) use ($otpifyCode, $exception) {
            return $event->otpifyCode === $otpifyCode
                && $event->code === '123456'
                && $event->exception === $exception;
        });
    }

    /** @test */
    public function it_does_not_dispatch_otp_verification_failed_event_when_disabled()
    {
        EventController::disableEvent('otp_verification_failed');

        $driver = new TestDriver();
        $otpifyCode = new TestOtpifyCode();
        $exception = new \Exception('Test exception');

        $driver->dispatchOtpVerificationFailed($otpifyCode, '123456', $exception);

        Event::assertNotDispatched(OtpVerificationFailed::class);
    }

    /** @test */
    public function it_does_not_dispatch_any_events_when_globally_disabled()
    {
        EventController::disableAll();

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();
        $otpifyCode = new TestOtpifyCode();
        $exception = new \Exception('Test exception');

        $driver->dispatchOtpSending($otpifiable, '123456', ['test' => 'data']);
        $driver->dispatchOtpSent($otpifiable, $otpifyCode);
        $driver->dispatchOtpVerifying($otpifyCode, '123456');
        $driver->dispatchOtpVerified($otpifyCode);
        $driver->dispatchOtpVerificationFailed($otpifyCode, '123456', $exception);

        Event::assertNotDispatched(OtpSending::class);
        Event::assertNotDispatched(OtpSent::class);
        Event::assertNotDispatched(OtpVerifying::class);
        Event::assertNotDispatched(OtpVerified::class);
        Event::assertNotDispatched(OtpVerificationFailed::class);
    }

    /** @test */
    public function it_respects_preset_settings()
    {
        EventController::setPreset('critical_only');

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();
        $otpifyCode = new TestOtpifyCode();

        // These should not be dispatched (disabled in critical_only preset)
        $driver->dispatchOtpSending($otpifiable, '123456', ['test' => 'data']);
        $driver->dispatchOtpVerifying($otpifyCode, '123456');

        // These should be dispatched (enabled in critical_only preset)
        $driver->dispatchOtpSent($otpifiable, $otpifyCode);
        $driver->dispatchOtpVerified($otpifyCode);
        $driver->dispatchOtpVerificationFailed($otpifyCode, '123456', new \Exception('Test'));

        Event::assertNotDispatched(OtpSending::class);
        Event::assertNotDispatched(OtpVerifying::class);
        Event::assertDispatched(OtpSent::class);
        Event::assertDispatched(OtpVerified::class);
        Event::assertDispatched(OtpVerificationFailed::class);
    }

    /** @test */
    public function it_respects_individual_overrides()
    {
        EventController::setPreset('critical_only');
        EventController::enableEvent('otp_sending'); // Override preset

        $driver = new TestDriver();
        $otpifiable = new TestOtpifiable();

        $driver->dispatchOtpSending($otpifiable, '123456', ['test' => 'data']);

        // Should be dispatched because of individual override
        Event::assertDispatched(OtpSending::class);
    }

    /** @test */
    public function it_can_get_event_configuration()
    {
        EventController::setPreset('debug_mode');
        EventController::enableEvent('otp_sending');

        $driver = new TestDriver();
        $config = $driver->getEventConfiguration();

        $this->assertIsArray($config);
        $this->assertArrayHasKey('global_enabled', $config);
        $this->assertArrayHasKey('preset', $config);
        $this->assertArrayHasKey('individual_overrides', $config);
        $this->assertArrayHasKey('event_status', $config);

        $this->assertTrue($config['global_enabled']);
        $this->assertEquals('debug_mode', $config['preset']);
        $this->assertTrue($config['event_status']['otp_sending']);
    }
}

// Test classes
class TestDriver
{
    use \Bbim\Otpify\Traits\DispatchesOtpEvents;
}

class TestOtpifiable
{
    public function getKey()
    {
        return 1;
    }

    public function getMorphClass()
    {
        return 'TestOtpifiable';
    }
}

class TestOtpifyCode
{
    public $id = 'test-id';
}
