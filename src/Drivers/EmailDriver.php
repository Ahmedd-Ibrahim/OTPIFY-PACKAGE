<?php

namespace Bbim\Otpify\Drivers;

use Closure;
use Illuminate\Http\Request;
use Bbim\Otpify\Contracts\Otpifiable;
use Bbim\Otpify\Contracts\OtpifyDriverInterface;
use Bbim\Otpify\Exceptions\OtpCodeAdditionalCheckException;
use Bbim\Otpify\Exceptions\OtpCodeAlreadyUsedException;
use Bbim\Otpify\Exceptions\OtpCodeExpiredException;
use Bbim\Otpify\Exceptions\OtpCodeIncorrectException;
use Bbim\Otpify\Exceptions\OtpCodeNotFoundException;
use Bbim\Otpify\Exceptions\OtpifiableNotEqualAuthUserException;
use Bbim\Otpify\Exceptions\TooManyOtpAttemptsException;
use Bbim\Otpify\Models\OtpifyCode;
use Bbim\Otpify\Notifications\OtpifyCodeMessage;
use Bbim\Otpify\Traits\CanOtpifyCode;
use Bbim\Otpify\Traits\RateLimitsOtp;
use Bbim\Otpify\Traits\DispatchesOtpEvents;

class EmailDriver implements OtpifyDriverInterface
{
    use CanOtpifyCode, RateLimitsOtp, DispatchesOtpEvents;

    /**
     * Execute the driver logic.
     */
    public function send(Request $request, Otpifiable $otpifiable, array $data = []): OtpifyCode
    {
        // Check rate limiting
        if ($this->hasTooManySendAttempts($otpifiable)) {
            throw new TooManyOtpAttemptsException(
                $this->availableInForSend($otpifiable)
            );
        }

        $code = generateRandomCode(config('otpify.code_length'));

        // Dispatch before sending
        $this->dispatchOtpSending($otpifiable, $code, $data);

        $otpifyCode = $this->createOtpifyCode($code, $otpifiable, auth()->user(), $data);
        $otpifiable->notify(new OtpifyCodeMessage($code, $otpifyCode->expiration_date));

        // Increment attempts
        $this->incrementSendAttempts($otpifiable);

        // Dispatch after sending
        $this->dispatchOtpSent($otpifiable, $otpifyCode);

        return $otpifyCode;
    }

    public function doesRequireVerifyingByOtp(Request $request, Otpifiable $otpifiable): bool
    {
        return $otpifiable->doesRequireVerifyingByOtp($request);
    }

    /**
     * Execute the driver logic.
     *
     * @return bool
     *
     * @throws OtpCodeAlreadyUsedException
     * @throws OtpCodeAdditionalCheckException
     * @throws OtpCodeExpiredException
     * @throws OtpCodeIncorrectException
     * @throws OtpCodeNotFoundException
     * @throws OtpifiableNotEqualAuthUserException
     */
    public function verify(Request $request, $vid, $code, Closure $additionalCheckCallback = null): bool|string
    {
        // Check rate limiting
        if ($this->hasTooManyVerifyAttempts($vid)) {
            throw new TooManyOtpAttemptsException(
                $this->availableInForVerify($vid)
            );
        }

        try {
            $otpifyCode = $this->getOtpifyCode($vid);

            $this->dispatchOtpVerifying($otpifyCode, $code);

            $this->verifyOtpifyCode($otpifyCode, $request, $code, $additionalCheckCallback);

            $this->setOtpExpiredAt($otpifyCode);

            // Clear rate limiting on success
            $this->clearVerifyAttempts($vid);

            $this->dispatchOtpVerified($otpifyCode);

            return true;
        } catch (\Throwable $e) {
            // Increment failed attempts
            $this->incrementVerifyAttempts($vid);

            $this->dispatchOtpVerificationFailed($otpifyCode ?? null, $code, $e);
            throw $e;
        }
    }
}
