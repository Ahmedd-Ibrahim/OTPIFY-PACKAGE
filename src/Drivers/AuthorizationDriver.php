<?php

namespace Bbim\Otpify\Drivers;

use App\Models\User;
use App\Support\Sms\Sms;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Bbim\Otpify\Contracts\Otpifiable;
use Bbim\Otpify\Contracts\OtpifyDriverInterface;
use Bbim\Otpify\Exceptions\OtpCodeAdditionalCheckException;
use Bbim\Otpify\Exceptions\OtpCodeAlreadyUsedException;
use Bbim\Otpify\Exceptions\OtpCodeExpiredException;
use Bbim\Otpify\Exceptions\OtpCodeIncorrectException;
use Bbim\Otpify\Exceptions\OtpCodeNotFoundException;
use Bbim\Otpify\Models\OtpifyCode;
use Bbim\Otpify\Traits\CanOtpifyCode;

class AuthorizationDriver implements OtpifyDriverInterface
{
    use CanOtpifyCode;

    /**
     * Execute the driver logic.
     */
    public function send(Request $request, Otpifiable $otpifiable, array $data = []): OtpifyCode
    {
        /** @var User $otpifiable */
        $verificationCode = generateRandomCode(config('otpify.verification_code_length'));

        $message = __('sms.send_verification_code', ['verification_code', $verificationCode]);
        $phoneNumber = $otpifiable->phone_number->formatE164();

        Sms::send($message, $phoneNumber);

        return $this->createOtpifyCode($verificationCode, $otpifiable, $otpifiable);
    }

    /**
     * Execute the driver logic.
     */
    public function doesRequireVerifyingByOtp(Request $request, Otpifiable $otpifiable): bool
    {
        return $otpifiable->doesRequireVerifyingByOtp($request);
    }

    /**
     * Execute the driver logic.
     *
     * @param  mixed  $vid
     * @param  mixed  $code
     *
     * @throws OtpCodeAdditionalCheckException
     * @throws OtpCodeAlreadyUsedException
     * @throws OtpCodeExpiredException
     * @throws OtpCodeIncorrectException
     * @throws OtpCodeNotFoundException
     */
    public function verify(Request $request, $vid, $code, ?Closure $additionalCheckCallback = null): string|bool
    {
        $otpifyCode = $this->getOtpifyCode($vid);

        if ($code !== $otpifyCode->otp_code) {
            throw new OtpCodeIncorrectException;
        }

        if ($otpifyCode->expired_at != null) {
            throw new OtpCodeAlreadyUsedException;
        }

        if ($this->isCodeExpired($otpifyCode->expiration_date)) {
            throw new OtpCodeExpiredException;
        }

        if ($additionalCheckCallback instanceof Closure && ! $additionalCheckCallback($request, $otpifyCode)) {
            throw new OtpCodeAdditionalCheckException;
        }

        $user = $otpifyCode->otpifiable;

        $user->update(['phone_number_verified_at' => now()]);

        Auth::setUser($user);

        $this->setOtpExpiredAt($otpifyCode);

        return $otpifyCode;
    }
}
