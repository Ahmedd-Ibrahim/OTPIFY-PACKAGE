<?php

namespace Bbim\Otpify\Traits;

use Bbim\Otpify\Contracts\Otpifiable;
use Illuminate\Cache\RateLimiter;

trait RateLimitsOtp
{
    protected function rateLimiter(): RateLimiter
    {
        return app(RateLimiter::class);
    }

    protected function getSendThrottleKey(Otpifiable $otpifiable): string
    {
        return 'otp-send:' . $otpifiable->getMorphClass() . ':' . $otpifiable->getKey();
    }

    protected function getVerifyThrottleKey(string $vid): string
    {
        return 'otp-verify:' . $vid;
    }

    protected function hasTooManySendAttempts(Otpifiable $otpifiable): bool
    {
        if (!config('otpify.rate_limiting.enabled', true)) {
            return false;
        }

        return $this->rateLimiter()->tooManyAttempts(
            $this->getSendThrottleKey($otpifiable),
            config('otpify.rate_limiting.max_sends', 3)
        );
    }

    protected function incrementSendAttempts(Otpifiable $otpifiable): void
    {
        if (!config('otpify.rate_limiting.enabled', true)) {
            return;
        }

        $this->rateLimiter()->hit(
            $this->getSendThrottleKey($otpifiable),
            config('otpify.rate_limiting.decay_minutes', 10) * 60
        );
    }

    protected function hasTooManyVerifyAttempts(string $vid): bool
    {
        if (!config('otpify.rate_limiting.enabled', true)) {
            return false;
        }

        return $this->rateLimiter()->tooManyAttempts(
            $this->getVerifyThrottleKey($vid),
            config('otpify.rate_limiting.max_verify_attempts', 5)
        );
    }

    protected function incrementVerifyAttempts(string $vid): void
    {
        if (!config('otpify.rate_limiting.enabled', true)) {
            return;
        }

        $this->rateLimiter()->hit(
            $this->getVerifyThrottleKey($vid),
            config('otpify.rate_limiting.lockout_minutes', 30) * 60
        );
    }

    protected function availableInForSend(Otpifiable $otpifiable): int
    {
        return $this->rateLimiter()->availableIn(
            $this->getSendThrottleKey($otpifiable)
        );
    }

    protected function availableInForVerify(string $vid): int
    {
        return $this->rateLimiter()->availableIn(
            $this->getVerifyThrottleKey($vid)
        );
    }

    protected function clearSendAttempts(Otpifiable $otpifiable): void
    {
        $this->rateLimiter()->clear(
            $this->getSendThrottleKey($otpifiable)
        );
    }

    protected function clearVerifyAttempts(string $vid): void
    {
        $this->rateLimiter()->clear(
            $this->getVerifyThrottleKey($vid)
        );
    }
}
