<?php

namespace Bbim\Otpify\Tests;

use Bbim\Otpify\Helpers\EventController;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset event configuration before each test
        EventController::reset();
    }

    protected function tearDown(): void
    {
        // Reset event configuration after each test
        EventController::reset();

        parent::tearDown();
    }
}
