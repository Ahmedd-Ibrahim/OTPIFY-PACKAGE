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
use Bbim\Otpify\Models\OtpifyCode;
use Bbim\Otpify\Notifications\OtpifyCodeMessage;
use Bbim\Otpify\Traits\CanOtpifyCode;

class EmailDriver implements OtpifyDriverInterface
{
    use CanOtpifyCode;

    /**
     * Execute the driver logic.
     */
    public function send(Request $request, Otpifiable $otpifiable, array $data = []): OtpifyCode
    {

        $code = generateRandomCode(config('otpify.code_length'));
        $otpifyCode = $this->createOtpifyCode($code, $otpifiable, auth()->user(), $data);
        $otpifiable->notify(new OtpifyCodeMessage($code, $otpifyCode->expiration_date));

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
        $otpifyCode = $this->getOtpifyCode($vid);

        $this->verifyOtpifyCode($otpifyCode, $request, $code);

        $this->setOtpExpiredAt($otpifyCode);

        return true;
    }
}
