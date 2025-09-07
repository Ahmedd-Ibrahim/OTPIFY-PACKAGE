<?php

namespace Bim\Otpify\Drivers;

use Closure;
use Illuminate\Http\Request;
use Bim\Otpify\Contracts\Otpifiable;
use Bim\Otpify\Contracts\OtpifyDriverInterface;
use Bim\Otpify\Exceptions\OtpCodeAdditionalCheckException;
use Bim\Otpify\Exceptions\OtpCodeAlreadyUsedException;
use Bim\Otpify\Exceptions\OtpCodeExpiredException;
use Bim\Otpify\Exceptions\OtpCodeIncorrectException;
use Bim\Otpify\Exceptions\OtpCodeNotFoundException;
use Bim\Otpify\Exceptions\OtpifiableNotEqualAuthUserException;
use Bim\Otpify\Models\OtpifyCode;
use Bim\Otpify\Notifications\OtpifyCodeMessage;
use Bim\Otpify\Traits\CanOtpifyCode;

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
