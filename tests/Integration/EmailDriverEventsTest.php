<?php

namespace Bbim\Otpify\Tests\Integration;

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

class EmailDriverEventsTest extends TestCase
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
    public function it_dispatches_events_when_sending_otp()
    {
        EventController::enableAll();

        $driver = new EmailDriver();
        $request = new Request();
        $otpifiable = new TestOtpifiable();

        // Mock the createOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['createOtpifyCode'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('createOtpifyCode')->willReturn($otpifyCode);

        $driver->send($request, $otpifiable, ['test' => 'data']);

        Event::assertDispatched(OtpSending::class);
        Event::assertDispatched(OtpSent::class);
    }

    /** @test */
    public function it_does_not_dispatch_events_when_globally_disabled()
    {
        EventController::disableAll();

        $driver = new EmailDriver();
        $request = new Request();
        $otpifiable = new TestOtpifiable();

        // Mock the createOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['createOtpifyCode'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('createOtpifyCode')->willReturn($otpifyCode);

        $driver->send($request, $otpifiable, ['test' => 'data']);

        Event::assertNotDispatched(OtpSending::class);
        Event::assertNotDispatched(OtpSent::class);
    }

    /** @test */
    public function it_respects_individual_event_settings()
    {
        EventController::enableAll();
        EventController::disableEvent('otp_sending');

        $driver = new EmailDriver();
        $request = new Request();
        $otpifiable = new TestOtpifiable();

        // Mock the createOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['createOtpifyCode'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('createOtpifyCode')->willReturn($otpifyCode);

        $driver->send($request, $otpifiable, ['test' => 'data']);

        Event::assertNotDispatched(OtpSending::class);
        Event::assertDispatched(OtpSent::class);
    }

    /** @test */
    public function it_dispatches_events_when_verifying_otp()
    {
        EventController::enableAll();

        $driver = new EmailDriver();
        $request = new Request();

        // Mock the getOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['getOtpifyCode', 'verifyOtpifyCode', 'setOtpExpiredAt'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('getOtpifyCode')->willReturn($otpifyCode);
        $driver->method('verifyOtpifyCode')->willReturn(true);
        $driver->method('setOtpExpiredAt')->willReturn(true);

        $driver->verify($request, 'test-vid', '123456');

        Event::assertDispatched(OtpVerifying::class);
        Event::assertDispatched(OtpVerified::class);
    }

    /** @test */
    public function it_dispatches_failure_event_when_verification_fails()
    {
        EventController::enableAll();

        $driver = new EmailDriver();
        $request = new Request();

        // Mock the getOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['getOtpifyCode', 'verifyOtpifyCode'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('getOtpifyCode')->willReturn($otpifyCode);
        $driver->method('verifyOtpifyCode')->willThrowException(new \Exception('Verification failed'));

        try {
            $driver->verify($request, 'test-vid', '123456');
        } catch (\Exception $e) {
            // Expected to throw
        }

        Event::assertDispatched(OtpVerifying::class);
        Event::assertDispatched(OtpVerificationFailed::class);
        Event::assertNotDispatched(OtpVerified::class);
    }

    /** @test */
    public function it_respects_preset_settings()
    {
        EventController::setPreset('critical_only');

        $driver = new EmailDriver();
        $request = new Request();
        $otpifiable = new TestOtpifiable();

        // Mock the createOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['createOtpifyCode'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('createOtpifyCode')->willReturn($otpifyCode);

        $driver->send($request, $otpifiable, ['test' => 'data']);

        // otp_sending should not be dispatched (disabled in critical_only)
        Event::assertNotDispatched(OtpSending::class);
        // otp_sent should be dispatched (enabled in critical_only)
        Event::assertDispatched(OtpSent::class);
    }

    /** @test */
    public function it_works_with_custom_configuration()
    {
        EventController::applyConfiguration([
            'enabled' => true,
            'preset' => 'all_disabled',
            'individual' => [
                'otp_sent' => true,
                'otp_verified' => true,
            ]
        ]);

        $driver = new EmailDriver();
        $request = new Request();
        $otpifiable = new TestOtpifiable();

        // Mock the createOtpifyCode method
        $driver = $this->getMockBuilder(EmailDriver::class)
            ->onlyMethods(['createOtpifyCode'])
            ->getMock();

        $otpifyCode = new TestOtpifyCode();
        $driver->method('createOtpifyCode')->willReturn($otpifyCode);

        $driver->send($request, $otpifiable, ['test' => 'data']);

        // Only individually enabled events should be dispatched
        Event::assertNotDispatched(OtpSending::class);
        Event::assertDispatched(OtpSent::class);
    }
}

// Test classes
class TestOtpifiable
{
    public function doesRequireVerifyingByOtp($request)
    {
        return true;
    }

    public function getPhoneNumber()
    {
        return '+1234567890';
    }

    public function getNationalId()
    {
        return '1234567890';
    }

    public function getMorphClass()
    {
        return 'TestOtpifiable';
    }

    public function getKey()
    {
        return 1;
    }

    public function notify($notification)
    {
        // Mock notification
    }
}

class TestOtpifyCode
{
    public $id = 'test-id';
    public $expiration_date;

    public function __construct()
    {
        $this->expiration_date = now()->addMinutes(5);
    }
}
